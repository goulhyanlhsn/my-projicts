import { useState } from "react";
export default function Post({ postName = "no text" }) {
  const [like, setLike] = useState(0);
  return (
    <div
      style={{
        padding: "20px",
        border: "3px solid #00b4e0",
        margin: "20px ",
        textAlign: "center",
        width: "32%",
        marginLeft: "34%",
      }}
    >
      <img />
      <h1>{postName}</h1>
      <hr />
      <button onClick={() => setLike(like + 1)}> {like}❤️‍🩹 </button>
    </div>
  );
}
