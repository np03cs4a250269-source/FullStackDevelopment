-- 1) add the column (run once)
ALTER TABLE Resource ADD Snippet TEXT NULL;

-- 2) put your old Week 2 snippets back as records (run once)
INSERT INTO Resource (Title, ResourceType, Platform, ResourceURL, ModuleID, Snippet) VALUES
('String Interpolation with Template Literals', 'Code', 'All',
 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Template_literals', 1,
'const studentName = "YOUR_NAME";
const moduleCount = 4;
const message = `Welcome back, ${studentName}! You have ${moduleCount} JS modules left.`;
console.log(message);'),
('Filter & Transform Arrays', 'Code', 'All',
 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/Array/filter', 1,
'const lessons = [
  { title: "Variables", done: true },
  { title: "DOM Events", done: false },
  { title: "Async JS", done: true }
];
const completed = lessons
  .filter(item => item.done)
  .map(item => item.title);
console.log(completed); // ["Variables", "Async JS"]'),
('Toggle Dark Mode or Active State', 'Code', 'All',
 'https://developer.mozilla.org/en-US/docs/Web/API/Element/classList', 1,
'const toggleBtn = document.querySelector("#theme-btn");
toggleBtn.addEventListener("click", () => {
  document.body.classList.toggle("dark-theme");
});');
