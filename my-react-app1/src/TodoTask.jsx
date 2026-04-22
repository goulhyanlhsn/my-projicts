import { useState } from "react";

export default function Todo() {
  const [task, setTask] = useState("");
  const [tasks, setTasks] = useState([]);
  const obj = { text: "gym", done: false };
  const [filter, setFilter] = useState("all");

  function filterTasks(status) {
    return tasks
      .map((t, index) => ({ ...t, originalIndex: index }))
      .filter((t) => {
        if (status === "all") return true;
        if (status === "done") return t.done;
        if (status === "notDone") return !t.done;
      });

    setTasks(newTasks);
  }
  return (
    <div>
      <h1>Todo List</h1>
      <input
        type="text"
        value={task}
        onChange={(e) => setTask(e.target.value)}
        placeholder="Enter a task"
      />

      <button
        onClick={() => {
          if (task.trim() !== "") {
            setTasks([...tasks, { text: task, done: false }]);
            setTask("");
          }
        }}
      >
        Add Task
      </button>
      <br />

      {filterTasks(filter).map((t, index) => (
        <li key={index}>
          <input
            type="checkbox"
            checked={t.done}
            onChange={() => toggleDone(t.originalIndex)}
          />

          <span
            style={{
              textDecoration: t.done ? "line-through" : "none",
            }}
          >
            {t.text}
          </span>
        </li>
      ))}
      <br />
      <button onClick={() => setFilter("all")}>All</button>
      <button onClick={() => setFilter("done")}>Done</button>
      <button onClick={() => setFilter("notDone")}>Not Done</button>
    </div>
  );
}
