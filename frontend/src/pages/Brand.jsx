import { useState, useEffect } from "react";
import api from "../services/api";

export default function Brand() {
  const [name, setName] = useState("");
  const [logo, setLogo] = useState(null);
  const [preview, setPreview] = useState(null);
  const [loading, setLoading] = useState(false);
  const [success, setSuccess] = useState("");
  const [brands, setBrands] = useState([]); 

  const fetchBrands = async () => {
    try {
      const res = await api.get("/brands");
      console.log("Fetched brands:", res.data);
      setBrands(res.data.data);
    } catch (err) {
      console.error("Failed to fetch brands");
    }
  };

  useEffect(() => {
    fetchBrands();
  }, []);

  const handleLogoChange = (e) => {
    const file = e.target.files[0];
    setLogo(file);
    if (file) {
      setPreview(URL.createObjectURL(file));
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);

    const formData = new FormData();
    formData.append("name", name);
    if (logo) formData.append("logo", logo);

    try {
      const res = await api.post("/brands", formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });

      if (res.data && res.data.message) {
        setSuccess("Brand created successfully!");
        setName("");
        setLogo(null);
        setPreview(null);
        fetchBrands(); 
      }
    } catch (err) {
      alert("Error creating brand");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-3xl mx-auto mt-10 space-y-10">

      {/* CREATE BRAND */}
      <div className="p-6 bg-white shadow-md rounded-lg mb-8">
        <h2 className="text-2xl font-bold mb-4 text-gray-800">
          Add New Brand
        </h2>

        {success && (
          <p className="bg-green-100 text-green-700 p-2 rounded mb-4">
            {success}
          </p>
        )}

        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="font-medium">Brand Name</label>
            <input
              type="text"
              required
              value={name}
              onChange={(e) => setName(e.target.value)}
              className="w-full mt-1 p-2 border rounded"
            />
          </div>

          <div>
            <input type="file" accept="image/*" onChange={handleLogoChange} />

            {preview && (
              <img
                src={preview}
                alt="Preview"
                className="mt-3 w-24 h-24 object-cover rounded"
              />
            )}
          </div>

          <button
            type="submit"
            disabled={loading}
            className="bg-black text-white px-4 py-2 rounded"
          >
            {loading ? "Saving..." : "Create Brand"}
          </button>
        </form>
      </div>

      {/* BRAND LIST */}
      <div className="p-6 bg-white shadow-md rounded-lg">
        <h3 className="text-xl font-semibold mb-4">Brand List</h3>

        {brands.length === 0 ? (
          <p className="text-gray-500">No brands found.</p>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {brands.map((brand) => (
              <div
                key={brand.id}
                className="flex items-center gap-4 p-4 border rounded"
              >
                {brand.logo && (
                  <img
                    src={brand.logo}
                    alt={brand.name}
                    className="w-12 h-12 object-contain"
                  />
                )}

                <div>
                  <p className="font-medium">{brand.name}</p>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>

    </div>
  );
}
