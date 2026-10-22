"use strict";

function formatDate(date) {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, "0");
  const day = String(date.getDate()).padStart(2, "0");
  return `${year}-${month}-${day}`;
}

const events = [
  { title: "First day of October", date: "2026-10-01" },
  { title: "Halloween", date: "2026-10-31" },
  { title: "Christmas", date: "2026-12-25" },
  { title: "Today", date: formatDate(new Date()) },
];

function parseEventDate(dateString) {
  const [year, month, day] = dateString.split("-").map(Number);
  return new Date(year, month - 1, day);
}

function daysBetween(today, target) {
  const todayMs = Date.UTC(today.getFullYear(), today.getMonth(), today.getDate());
  const targetMs = Date.UTC(target.getFullYear(), target.getMonth(), target.getDate());
  return Math.round((targetMs - todayMs) / (1000 * 60 * 60 * 24));
}

function escapeHtml(value) {
  return value
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function writeEventTimeline() {
  document.write('<ul class="list-disc space-y-2 pl-5">');
  for (const event of events) {
    const today = new Date();
    const target = parseEventDate(event.date);
    const days = daysBetween(today, target);
    let status;
    let color;
    if (days > 0) {
      status = `${days} days remaining`;
      color = "#16733b";
    } else if (days < 0) {
      status = `Passed ${Math.abs(days)} days ago`;
      color = "#62676d";
    } else {
      status = "Happening Today!";
      color = "#a64b00";
    }
    document.write(
      `<li>${escapeHtml(event.title)} - <time datetime="${formatDate(target)}">${formatDate(target)}</time>: <span style="color: ${color}">${status}</span></li>`,
    );
  }
  document.write("</ul>");
}

function sanitizeString(rawString) {
  return rawString.replace(/[^a-z0-9]/gi, "").toLowerCase();
}

function isPalindrome(rawString) {
  const sanitized = sanitizeString(rawString);
  const reversed = sanitized.split("").reverse().join("");
  return sanitized === reversed;
}

const palindromeTests = [
  "Mr. Owl ate my metal worm.",
  "I’m on a seafood diet. I see food and I eat it.",
  "level",
  "Love is sharing your popcorn.",
  "Was it a car or a cat I saw?",
  "Never odd or even.",
  "JavaScript makes the web interactive.",
];

function writePalindromeResults() {
  document.write('<ol class="list-decimal space-y-2 pl-5">');
  for (const rawString of palindromeTests) {
    const palindrome = isPalindrome(rawString);
    const original = escapeHtml(rawString);
    const styledText = palindrome
      ? `<strong class="font-bold" style="color: #b42328">${original}</strong>`
      : `<em class="italic" style="color: #62676d">${original}</em>`;
    const result = palindrome ? "Palindrome" : "Not a palindrome";
    document.write(`<li>${styledText} (${result})</li>`);
  }
  document.write("</ol>");
}
