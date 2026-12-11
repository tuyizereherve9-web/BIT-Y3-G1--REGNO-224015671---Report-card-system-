// Shows the grade next to the marks field while the user types (asks the JSON API with fetch).
document.addEventListener('DOMContentLoaded', function () {
  var input = document.querySelector('[data-grade-url]');
  if (!input) { return; }
  var target = document.getElementById(input.getAttribute('data-grade-target'));
  var url = input.getAttribute('data-grade-url');
  var timer = null;

  function update() {
    var value = input.value.trim();
    if (value === '') { target.textContent = ''; return; }
    fetch(url + '&marks=' + encodeURIComponent(value), { headers: { 'Accept': 'application/json' } })
      .then(function (response) { return response.json(); })
      .then(function (data) {
        target.textContent = data.valid ? '→ Grade ' + data.grade : '(invalid)';
      })
      .catch(function () { target.textContent = ''; });
  }

  input.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(update, 200);
  });
  update();
});
