import { useEffect, useState } from "react";
import { useNavigate } from "@tanstack/react-router";
import { getUser } from "@/lib/auth";

export function useRole() {
  const user = getUser();
  return { user, role: user?.role ?? "cavalier" };
}

export function RoleGate({ allow, children }) {
  const navigate = useNavigate();
  const [pret, setPret] = useState(false);
  const { user, role } = useRole();

  useEffect(() => {
    if (!user) {
      navigate({ to: "/auth", replace: true });
    } else if (!allow.includes(role)) {
      navigate({ to: `/${role}`, replace: true });
    } else {
      setPret(true);
    }
  }, []);

  return pret ? children : null;
}