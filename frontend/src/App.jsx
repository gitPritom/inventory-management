import { useEffect, useState } from 'react';
import { useNavigate, NavLink } from 'react-router-dom';

// const location = useLocation();

// useEffect(() => {
//   if (
//     location.pathname.startsWith("/brands") ||
//     location.pathname.startsWith("/products") ||
//     location.pathname.startsWith("/categories") ||
//     location.pathname.startsWith("/inventory")
//   ) {
//     setInventoryOpen(true);
//   }
// }, [location.pathname]);


export default function App({ children }) {
  const navigate = useNavigate();
  const [inventoryOpen, setInventoryOpen] = useState(false);

  useEffect(() => {
    const token = localStorage.getItem("token");
    if (!token) navigate("/");
  }, [navigate]);

  const logout = async () => {
    try {
      await api.post("/logout");
      localStorage.removeItem("token");
    }
    catch (e) {
      console.error("Logout failed:", e);
    }
    finally {
      localStorage.removeItem("token");
      navigate("/", { replace: true });
    }
  }

  return (
    <div className="min-h-screen flex bg-gray-100">

      {/* Sidebar */}
      <aside className="w-60 bg-white border-r border-gray-200 p-6 flex flex-col">

        <h2 className="text-xl font-bold mb-6">Inventory</h2>

        <nav className="flex-1 space-y-5">

          {/* Dashboard */}
          <NavLink
            to="/dashboard"
            className="block px-3 py-2 rounded hover:bg-gray-50 transition"
          >
            Dashboard
          </NavLink>

          {/* Inventory Collapsible Section */}
          <div>
            <button
              onClick={() => setInventoryOpen(!inventoryOpen)}
              className="w-full flex justify-between items-center px-3 py-2 rounded hover:bg-gray-50 transition"
            >
              <span className="font-medium">Inventory</span>

              {/* Chevron Icon */}
              <svg
                className={`w-4 h-4 transition-transform ${inventoryOpen ? "rotate-90" : ""}`}
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
                viewBox="0 0 24 24"
              >
                <path d="M9 5l7 7-7 7" />
              </svg>
            </button>

            {/* Animated Dropdown */}
            <div
              className={`overflow-hidden transition-all duration-300 ${inventoryOpen ? "max-h-96" : "max-h-0"
                }`}
            >
              <div className="mt-2 pl-4 space-y-1">

                <NavLink
                  to="/brands"
                  className={({ isActive }) =>
                    `block px-3 py-2 rounded transition
     ${isActive ? "bg-gray-200 font-semibold" : "hover:bg-gray-100"}`
                  }
                >
                  Brand
                </NavLink>


                <NavLink to="/categories" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Category
                </NavLink>

                <NavLink to="/products" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Product
                </NavLink>

                <NavLink to="/inventory" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Stock Management
                </NavLink>

              </div>
            </div>
          </div>
        </nav>

        <button
          onClick={logout}
          className="text-red-500 text-sm hover:underline mt-auto"
        >
          Logout
        </button>

      </aside>

      {/* Page content */}
      <main className="flex-1 p-10">
        {children}
      </main>

    </div>
  );
}
