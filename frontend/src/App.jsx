import { useEffect } from 'react';
import { useNavigate, Link } from 'react-router-dom';

export default function App({ children}) {
  const navigate = useNavigate();

  useEffect(() => {
    const token = localStorage.getItem("token");
    if(!token) navigate("/");
  }, [navigate]);

  return (
    <div className='min-h-screen flex bg-gray-100'>

      {/* sidebar */}
      <aside className='w-56 bg-white border-r border-gray-200 p-6 flex flex-col'>
        <h2 className='text-lg font-semibold mb-8'>Inventory</h2>

        <nav className='flex-1 space-y-2'> 
          <Link to='/dashboard' 
          className='block px-3 py-2 rounded hover:bg-gray-50 transition-colors'>
           Dashboard
          </Link>
        </nav>
        <button
          onClick={() => { localStorage.removeItem("token"); navigate("/"); }}
          className="text-red-500 text-sm hover:underline mt-auto"
        >
          Logout
        </button>
      </aside>

       {/* Page Content */}
      <main className="flex-1 p-10">
        {children}
      </main>
    </div>
  );
}