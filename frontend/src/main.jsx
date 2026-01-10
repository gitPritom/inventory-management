import React from 'react';
import ReactDOM from "react-dom/client";
import {
  createBrowserRouter,
  RouterProvider,
} from "react-router-dom";
import App from "./App.jsx";
import Login from './pages/Login.jsx';
import Dashboard from './pages/Dashboard.jsx';
import BrandCreate from './pages/Brand.jsx';
import './index.css';


const router = createBrowserRouter([
  { path: "/", element: <Login /> },
  { path: "/dashboard", element: <App><Dashboard /> </App> },
  { path: "/brands", element: <App><BrandCreate /></App> },
  { path: "*", element: <div className="p-6">404 Not Found</div> },
]);

ReactDOM.createRoot(document.getElementById('root')).render(
  <React.StrictMode>
    <RouterProvider router={router} />
  </React.StrictMode>
);