import { useEffect, useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';

export default function App({ children }) {
  const navigate = useNavigate();
  const [inventoryOpen, setInventoryOpen] = useState(false); // NEW

  useEffect(() => {
    const token = localStorage.getItem("token");
    if (!token) navigate("/");
  }, [navigate]);

  return (
    <div className="min-h-screen flex bg-gray-100">

      {/* Sidebar */}
      <aside className="w-60 bg-white border-r border-gray-200 p-6 flex flex-col">

        <h2 className="text-xl font-bold mb-6">Inventory</h2>

        <nav className="flex-1 space-y-5">

          {/* Dashboard */}
          <Link
            to="/dashboard"
            className="block px-3 py-2 rounded hover:bg-gray-50 transition"
          >
            Dashboard
          </Link>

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
              className={`overflow-hidden transition-all duration-300 ${
                inventoryOpen ? "max-h-96" : "max-h-0"
              }`}
            >
              <div className="mt-2 pl-4 space-y-1">

                <Link to="/brands/create" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Add Brand
                </Link>

                <Link to="/brands" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Brand List
                </Link>

                <Link to="/categories/create" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Add Category
                </Link>

                <Link to="/products/create" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Add Product
                </Link>

                <Link to="/products" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Product List
                </Link>

                <Link to="/inventory" className="block px-3 py-2 rounded hover:bg-gray-100">
                  Stock Management
                </Link>

              </div>
            </div>
          </div>
        </nav>

        {/* Logout */}
        <button
          onClick={() => { localStorage.removeItem("token"); navigate("/"); }}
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
