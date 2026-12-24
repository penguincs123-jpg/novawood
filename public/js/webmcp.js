/**
 * Nova Wood - WebMCP tools
 *
 * Registers the store's search, catalogue and cart as tools for AI agents
 * running in the visitor's browser. Does nothing in browsers without WebMCP.
 */
(function () {
    'use strict';

    // Current Chrome exposes document.modelContext; earlier builds used navigator.modelContext.
    const contexts = [document.modelContext, navigator.modelContext].filter(
        (context, i, all) => context && typeof context.registerTool === 'function' && all.indexOf(context) === i
    );
    if (!contexts.length) return;

    const base = document.currentScript.dataset.base.replace(/\/$/, '');
    const site = document.currentScript.dataset.site;
    const text = (value) => ({
        content: [{ type: 'text', text: typeof value === 'string' ? value : JSON.stringify(value) }]
    });

    async function request(path, options) {
        const response = await fetch(base + path, Object.assign({ credentials: 'same-origin' }, options));
        if (response.status === 404) throw new Error('Not found: ' + path);
        if (!response.ok) throw new Error('Nova Wood returned HTTP ' + response.status);
        return response;
    }

    const markdown = async (path) =>
        text(await (await request(path, { headers: { Accept: 'text/markdown' } })).text());

    const tools = [
        {
            name: 'search_products',
            description: 'Search Nova Wood furniture by product name or SKU. Returns id, name, price in EGP and URL. ' +
                'Product names are mostly in Arabic, so try an Arabic term if an English one finds nothing.',
            inputSchema: {
                type: 'object',
                properties: {
                    query: { type: 'string', minLength: 2, description: 'Part of a product name, e.g. "مكتب" or "desk"' }
                },
                required: ['query']
            },
            annotations: { readOnlyHint: true },
            async execute({ query }) {
                const response = await request('/search/live?q=' + encodeURIComponent(query));
                const { products } = await response.json();
                return text({
                    currency: 'EGP',
                    products: products.map((p) => ({
                        id: Number(p.id),
                        name: p.name,
                        slug: p.slug,
                        price: Number(Number(p.sale_price) ? p.sale_price : p.price),
                        url: site + '/products/' + p.slug
                    }))
                });
            }
        },
        {
            name: 'list_products',
            description: 'List Nova Wood products with prices in EGP, optionally limited to one category.',
            inputSchema: {
                type: 'object',
                properties: {
                    category: {
                        type: 'string',
                        description: 'Category slug, e.g. office-furniture, bedroom, living-room, kitchen. Omit for all products.'
                    },
                    page: { type: 'integer', minimum: 1, description: 'Page number, starting at 1' }
                }
            },
            annotations: { readOnlyHint: true },
            async execute({ category, page }) {
                const path = category ? '/category/' + encodeURIComponent(category) : '/products';
                return markdown(path + '?page=' + (Number(page) || 1));
            }
        },
        {
            name: 'get_product',
            description: 'Get the price, availability, dimensions, materials and product ID of one Nova Wood product.',
            inputSchema: {
                type: 'object',
                properties: { slug: { type: 'string', description: 'Product slug, as returned by search_products' } },
                required: ['slug']
            },
            annotations: { readOnlyHint: true },
            async execute({ slug }) {
                return markdown('/products/' + encodeURIComponent(slug));
            }
        },
        {
            name: 'get_store_info',
            description: 'Get Nova Wood contact details, product categories and links to its policies.',
            inputSchema: { type: 'object', properties: {} },
            annotations: { readOnlyHint: true },
            async execute() {
                return markdown('/llms.txt');
            }
        },
        {
            name: 'add_to_cart',
            description: "Add a product to the visitor's Nova Wood shopping cart. Does not place an order or take payment.",
            inputSchema: {
                type: 'object',
                properties: {
                    product_id: { type: 'integer', minimum: 1, description: 'Product ID from search_products or get_product' },
                    quantity: { type: 'integer', minimum: 1, default: 1 }
                },
                required: ['product_id']
            },
            annotations: { readOnlyHint: false },
            async execute({ product_id, quantity }) {
                const csrf = document.querySelector('meta[name="csrf-token"]');
                const response = await request('/cart/add', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf ? csrf.content : '',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({ product_id: product_id, quantity: quantity || 1 })
                });
                const result = await response.json();
                if (!result.success) throw new Error(result.message || 'Could not add the product to the cart.');
                return text(result.message + ' Cart: ' + base + '/cart');
            }
        }
    ];

    contexts.forEach((context) => tools.forEach((tool) => {
        // registerTool may return a promise, so catch both a throw and a rejection
        try {
            const registered = context.registerTool(tool);
            if (registered && registered.catch) registered.catch((e) => console.warn('[WebMCP]', tool.name, e));
        } catch (e) {
            console.warn('[WebMCP]', tool.name, e);
        }
    }));
})();
