import { useState } from "react";
import api from "../services/api";

export default function BrandCreate() {
  const [name, setName] = useState("");
  const [logo, setLogo] = useState(null);
  const [preview, setPreview] = useState(null);
  const [loading, setLoading] = useState(false);
  const [success, setSuccess] = useState("");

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
        headers: { "Content-Type": "multipart/form-data" }
      });

      setSuccess("Brand created successfully!");
      setName("");
      setLogo(null);
      setPreview(null);
    } catch (err) {
      alert("Error creating brand");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-lg mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
      <h2 className="text-2xl font-bold mb-4 text-gray-800">Add New Brand</h2>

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
            placeholder="Enter brand name (e.g., Apple)"
            className="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-black"
          />
        </div>

        <div>
          <label className="font-medium">Brand Logo</label>
          <input
            type="file"
            accept="image/*"
            onChange={handleLogoChange}
            className="w-full mt-1"
          />

          {preview && (
            <img
              src={preview}
              alt="Preview"
              className="mt-3 w-24 h-24 object-cover rounded shadow"
            />
          )}
        </div>

        <button
          type="submit"
          disabled={loading}
          className="bg-black text-white px-4 py-2 rounded hover:bg-gray-900"
        >
          {loading ? "Saving..." : "Create Brand"}
        </button>
      </form>
    </div>
  );
}
