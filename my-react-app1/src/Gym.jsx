import { useEffect, useState } from "react";

export default function Users() {
  const [users, setUsers] = useState([]);
  const [input, setInput] = useState(""); // 🆕 input state
  const [saved, setSaved] = useState("");

  useEffect(() => {
    fetch("https://jsonplaceholder.typicode.com/users")
      .then((res) => res.json())
      .then((data) => {
        setUsers(data);
      });
  }, []);

  return (
    <div>
      <h1>Users List 👤</h1>

      {/* input صحيح */}
      <input
        type="text"
        value={input}
        onChange={(e) => setInput(e.target.value)}
      />

      {/* button */}
      <button onClick={() => setSaved(input)}>Add user</button>

      {/* عرض users */}
      <ul>
        {users.map((user) => (
          <li key={user.id}>Name: {user.name}</li>
        ))}
      </ul>

      {/* عرض القيمة */}
      <p>{saved}</p>
    </div>
  );
}
