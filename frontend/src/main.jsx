import React from 'react';
import ReactDOM from "react-dom/client";
import {
  createBrowserRouter,
  RouterProvider,
} from "react-router-dom";
import App from "./App.jsx";
import Login from './pages/Login.jsx';
import Dashboard from './pages/Dashboard.jsx';
import BrandCreate from './pages/BrandCreate.jsx';
import './index.css';


const router = createBrowserRouter([
  { path: "/", element: <Login /> },
  { path: "/dashboard", element: <App><Dashboard /> </App> },
  { path: "/brands/create", element: <App><BrandCreate /></App> },
]);

ReactDOM.createRoot(document.getElementById('root')).render(
  <React.StrictMode>
    <RouterProvider router={router} />
  </React.StrictMode>
);