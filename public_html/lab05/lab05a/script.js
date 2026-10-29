const form = document.getElementById("contact-form");
let contact = null;
function formatPhone(phone) {
  return phone.replace(/^\((\d{3})\) (\d{3})-(\d{4})$/, "$1-$2-$3");
}
// Short lines keep long names and addresses readable on smaller screens.
function wrapText(text) {
  return text
    .match(/.{1,24}(?:\s|$)|.{1,24}/g)
    .map((line) => line.trim())
    .filter(Boolean);
}
function drawCard() {
  const curves = $("#curves").empty();
  [
    ["name", contact.name],
    ["address", contact.address],
    ["phone", contact.phone],
  ].forEach(([kind, text]) => {
    wrapText(text).forEach((line) => {
      const row = $("<div>").addClass("arc-row").appendTo(curves);
      const arc = $("<div>")
        .addClass("arc arc-" + kind)
        .text(line)
        .appendTo(row);
      // Fit the straight text first, then distribute its letters around the arc.
      const available = curves.width() - 24;
      if (arc.width() > available) {
        arc.css("font-size", (parseFloat(arc.css("font-size")) * available) / arc.width());
      }
      arc.arctext({ radius: Math.max(100, arc.width() * 0.85), dir: 1 });
    });
  });
}
form.addEventListener("submit", (event) => {
  event.preventDefault();
  const name = document.getElementById("name");
  const address = document.getElementById("address");
  const phone = document.getElementById("phone");
  const errors = [];
  [name, address, phone].forEach((input) => input.removeAttribute("aria-invalid"));
  if (!/^[\p{L} ]+$/u.test(name.value) || !name.value.trim())
    errors.push([name, "Enter a name containing only letters and spaces."]);
  if (!address.value.trim()) errors.push([address, "Enter your address."]);
  if (!/^\(\d{3}\) \d{3}-\d{4}$/.test(phone.value))
    errors.push([phone, "Use the phone format (416) 555-5555."]);
  document.getElementById("error").textContent = errors.map((error) => error[1]).join(" ");
  if (errors.length) {
    document.getElementById("result").hidden = true;
    document.getElementById("announcement").textContent = "";
    errors.forEach(([input]) => input.setAttribute("aria-invalid", "true"));
    errors[0][0].focus();
    return;
  }
  if (!window.jQuery || !jQuery.fn.arctext) {
    document.getElementById("error").textContent =
      "The text library could not load. Check your connection and reload the page.";
    return;
  }
  contact = {
    name: name.value.trim(),
    address: address.value.trim(),
    phone: formatPhone(phone.value),
  };
  document.getElementById("result").hidden = false;
  drawCard();
  document.getElementById("announcement").textContent =
    `Output: ${contact.name}. ${contact.address}. ${contact.phone}.`;
});
let resizeTimer;
window.addEventListener("resize", () => {
  clearTimeout(resizeTimer);
  resizeTimer = setTimeout(() => {
    if (contact && !document.getElementById("result").hidden) drawCard();
  }, 100);
});
