import { useState, useEffect } from "react";
export default function Loginn() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");
  const user = localStorage.getItem("user");
  const pass = localStorage.getItem("pass");
  const [count, setCount] = useState(0);

  function login() {
    if (email === "") {
      setError("  Email is required");
      setSuccess("");
    } else if (!email.includes("@gmail.com")) {
      setError("This is not Email");
      setSuccess("");
    } else if (password.length < 6) {
      setError("Password is required");
      setSuccess("");
    } else {
      setError("");
      setSuccess("Login successful");
      // perform login logic here
    }
  }

  function Sad() {
    useEffect(() => {
      fetch("https://jsonplaceholder.typicode.com/users")
        .then((res) => res.json())
        .then((data) => {
          console.log(data);
        });
    }, []);

    return <h1>Hello</h1>;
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
      <input
        onChange={(e) => setEmail(e.target.value)}
        type="email"
        placeholder="Email"
        value={email}
      />
      <input
        onChange={(e) => setPassword(e.target.value)}
        type="password"
        placeholder="Password"
        value={password}
      />
      <h6 style={{ color: "red" }}>{error}</h6>
      <h6 style={{ color: "green" }}>{success}</h6>
      <button onClick={login}>Login</button>
    </div>
  );
}
