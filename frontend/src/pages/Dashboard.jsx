import { useEffect, useState } from "react";
import api from "../services/api.js";

export default function Dashboard() {
  const [me, setMe] = useState(null);

  useEffect(() => {
    api.get("/me")
      .then((res) => setMe(res.data))
      .catch(() => {
        // token invalid/expired
        localStorage.removeItem("token");
        window.location.href = "/";
      });
  }, []);

  return (
    <div>
      <h2>Dashboard</h2>
      {me ? <p>Welcome, {me.name}</p> : <p>Loading...</p>}
    </div>
  );
}
