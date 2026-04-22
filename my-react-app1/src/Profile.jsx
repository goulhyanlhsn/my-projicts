export default function Profile({ name, age, city }) {
  function handleClick() {
    alert(`Welcome ${name} your Age ${age} , city ${city}👋`);
  }

  return (
    <div
      style={{
        border: "1px solid black",
        padding: "10px",
        margin: "10px",
        borderRadius: "5px",
        backgroundColor: "#f0f0f0",

        width: "300px",
        textAlign: "center",
      }}
    >
      <h1 style={{ color: "#0003c5" }}>Profil-User</h1>
      <h2>Name :{name}</h2>
      <br />

      <h2>Age :{age >= 18 ? `🟢 Adult ${age}` : `🔴 Minor ${age}`}</h2>
      <br />

      <h2>City :{city}</h2>
      <button
        onClick={handleClick}
        style={{
          padding: "10px 20px",
          backgroundColor: "#007bff",
          color: "white",
          border: "none",
          borderRadius: "5px",
          cursor: "pointer",
        }}
      >
        Show Profile
      </button>
    </div>
  );
}
