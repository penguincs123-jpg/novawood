export interface AuthUser {
  id: number;
  roleId: number;
  roleSlug: string;
  email: string;
  firstName: string;
  lastName: string;
}

declare global {
  namespace Express {
    interface Request {
      user?: AuthUser;
    }
  }
}
