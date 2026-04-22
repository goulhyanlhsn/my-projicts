import { useState } from "react";
export default function Max() {
  const [count, setCount] = useState(0);
  const [show, setShow] = useState(false);
  const [isLogged, setIsLogged] = useState(false);
  if (count === 10) {
    return <p>Maaaaaaaaaaaaaaax</p>;
  }
  return (
    <div>
      <h1>Max</h1>
      <h3>Count : {count}</h3>
      <button onClick={() => setCount(count + 1)}>+</button>
      <button onClick={() => setCount(count - 1)}> - </button>
      <br />
      <br />
      <button onClick={() => setShow(!show)}>Show/Hide</button>
      {show && <p>**************</p>}
      {/* ---------------------------------------- */}
      <p>-----------------------------------------------</p>

      {/* 2. button */}
      <button onClick={() => setIsLogged(!isLogged)}>
        {isLogged ? "Logout" : "Login"}
      </button>

      {/* 3. message */}
      <p>{isLogged ? "Welcome Hassan 👋" : "Please login ❗"}</p>
    </div>
  );
}
