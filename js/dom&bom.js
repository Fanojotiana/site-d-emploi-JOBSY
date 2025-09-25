// DOM

// BOM
let w = window.innerWidth;
let h = window.innerHeight;
console.log(w, h);

function CursorMoov() {
  let header = document.querySelector("header");

  header.addEventListener("mousemove", (e) => {
    let cursor = document.createElement("div");
    cursor.className = "cursor";
    cursor.style = `top:${e.clientY}px;left:${e.clientX}px;`;
    header.appendChild(cursor);
    console.log(e.clientY, e.clientX);

    setTimeout(() => {
      header.removeChild(cursor);
    }, 100);
  });
}
setInterval(CursorMoov, 100);
