import { useState } from "react";
export default function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");
  const user = localStorage.getItem("user");
  const pass = localStorage.getItem("pass");
  function clear() {
    localStorage.removeItem("user");
    localStorage.removeItem("pass");
  }

  function login() {
    if (email === "") {
      setError("Email is required");
      setSuccess("");
    } else if (!email.includes("@")) {
      setError("This is not Email");
      setSuccess("");
    } else if (password.length < 6) {
      setError("Password is required");
      setSuccess("");
    } else {
      setError("");
      setSuccess("Login successful");
      // perform login logic here
      localStorage.setItem("user", email);
      localStorage.setItem("pass", password);
      setEmail("");
      setPassword("");
    }
  }
  return (
    <div
      style={{
        display: "flex",
        flexDirection: "column",
        alignItems: "center",
        gap: "10px",
        marginTop: "20px",
        width: "300px",
        margin: "0 auto",
        border: "1px solid black",
        padding: "20px",
        borderRadius: "10px",
        backgroundColor: "#f2f2f2",
      }}
    >
      <h1>login</h1>
      <input
        onChange={(e) => setEmail(e.target.value)}
        type="email"
        value={email}
      />
      <input
        onChange={(e) => setPassword(e.target.value)}
        type="password"
        value={password}
      />
      <p style={{ color: "red" }}>{error}</p>
      <p style={{ color: "green" }}>{success}</p>
      <button style={{}} onClick={login}>
        Login
      </button>
      <p>Welcome back {user}</p>
      <p>Welcome back {pass}</p>
      <button onClick={clear}>clear</button>
    </div>
  );
}
