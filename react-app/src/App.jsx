
import { useEffect, useState } from "react";
import "./App.css";

function App() {
  const [properties, setProperties] = useState([]);
  const [search, setSearch] = useState("");
  const [city, setCity] = useState("All");
  const [gender, setGender] = useState("All");
  const [maxBudget, setMaxBudget] = useState("");
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    fetch("http://localhost/student-accommodation/api/properties.php")
      .then((response) => {
        if (!response.ok) {
          throw new Error("Failed to fetch properties");
        }
        return response.json();
      })
      .then((data) => {
        if (data.success) {
          setProperties(data.properties);
        } else {
          setError(data.message || "Unable to load properties.");
        }
      })
      .catch(() => {
        setError("Unable to connect to the StayNest database.");
      })
      .finally(() => {
        setLoading(false);
      });
  }, []);

  const cities = [
    "All",
    ...new Set(
      properties.map((property) => property.city).filter(Boolean)
    ),
  ];

  const filteredProperties = properties.filter((property) => {
    const searchText = search.toLowerCase();

    const matchesSearch =
      (property.name || "").toLowerCase().includes(searchText) ||
      (property.city || "").toLowerCase().includes(searchText) ||
      (property.location || "").toLowerCase().includes(searchText);

    const matchesCity =
      city === "All" || property.city === city;

    const matchesGender =
      gender === "All" ||
      (property.gender || "").toLowerCase() === gender.toLowerCase() ||
      (property.gender || "").toLowerCase() === "any";

    const matchesBudget =
      maxBudget === "" ||
      Number(property.price) <= Number(maxBudget);

    return (
      matchesSearch &&
      matchesCity &&
      matchesGender &&
      matchesBudget
    );
  });

  return (
    <div className="staynest-react">

      <header className="react-header">
        <h1>StayNest</h1>
        <p>Find your perfect student accommodation</p>
      </header>

      <main className="react-content">

        <h2>Available Student Accommodation</h2>

        <div className="filter-section">

          <input
            type="text"
            placeholder="Search property or location..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />

          <select
            value={city}
            onChange={(e) => setCity(e.target.value)}
          >
            {cities.map((item) => (
              <option key={item} value={item}>
                {item === "All" ? "All Cities" : item}
              </option>
            ))}
          </select>

          <select
            value={gender}
            onChange={(e) => setGender(e.target.value)}
          >
            <option value="All">All Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Any">Any</option>
          </select>

          <input
            type="number"
            placeholder="Maximum budget"
            value={maxBudget}
            onChange={(e) => setMaxBudget(e.target.value)}
            min="0"
          />

        </div>

        {loading && <p>Loading properties...</p>}

        {error && <p>{error}</p>}

        {!loading && !error && (
          <p className="result-count">
            {filteredProperties.length} properties found
          </p>
        )}

        <div className="property-grid">

          {filteredProperties.map((property) => (

            <div className="property-card" key={property.id}>

              {property.image && (
                <img
                  src={property.image}
                  alt={property.name}
                  className="property-image"
                  onError={(e) => {
                    e.currentTarget.style.display = "none";
                  }}
                />
              )}

              <div className="property-info">

                <h3>{property.name}</h3>

                <p>
                  Location: {property.location}, {property.city}
                </p>

                <p>Gender: {property.gender}</p>

                <p>Room: {property.room_type}</p>

                <p>Rating: ⭐ {property.rating}</p>

                <h3>₹{property.price} / month</h3>

                <p>{property.description}</p>

              </div>

            </div>

          ))}

        </div>

        {!loading && !error && filteredProperties.length === 0 && (
          <p className="no-results">
            No matching properties found.
          </p>
        )}

      </main>

    </div>
  );
}

export default App;
