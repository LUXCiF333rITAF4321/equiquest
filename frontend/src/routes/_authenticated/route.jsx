import { createFileRoute, Outlet, redirect } from "@tanstack/react-router";
import { getUser } from "@/lib/auth";

export const Route = createFileRoute("/_authenticated")({
  ssr: false,
  beforeLoad: async () => {
    const user = getUser();
    if (!user) throw redirect({ to: "/auth" });

    const role = user.role ?? "cavalier";
    return { user, role };
  },
  component: () => <Outlet />,
});