// Live student search. While the user types, the page asks the JSON API (fetch) and rebuilds the table rows.
// The input needs: data-live-search, data-endpoint, data-target (tbody id), data-status (status element id).
document.addEventListener('DOMContentLoaded', function () {
  var input = document.querySelector('[data-live-search]');
  if (!input) { return; }

  var endpoint = input.getAttribute('data-endpoint');
  var tbody = document.getElementById(input.getAttribute('data-target'));
  var status = document.getElementById(input.getAttribute('data-status'));
  var canEdit = input.getAttribute('data-can-edit') === '1';
  var editUrl = input.getAttribute('data-edit-url');
  var reportUrl = input.getAttribute('data-report-url');
  var timer = null;
  var latest = 0;       // ignore answers that arrive late for an older search

  function cell(row, text) {
    var td = document.createElement('td');
    td.textContent = text;       // textContent (not innerHTML) so user data can never run as HTML
    row.appendChild(td);
  }

  function link(text, href, extraClass) {
    var a = document.createElement('a');
    a.className = 'btn small ' + extraClass;
    a.href = href;
    a.textContent = text;
    return a;
  }

  function render(students) {
    tbody.textContent = '';
    if (students.length === 0) {
      var empty = document.createElement('tr');
      var td = document.createElement('td');
      td.colSpan = 5;
      td.textContent = 'No students found.';
      empty.appendChild(td);
      tbody.appendChild(empty);
      return;
    }
    for (var i = 0; i < students.length; i++) {
      var s = students[i];
      var tr = document.createElement('tr');
      cell(tr, s.reg_number);
      cell(tr, s.full_name);
      cell(tr, s.class_name);
      cell(tr, s.parent_name ? s.parent_name : '–');
      var actions = document.createElement('td');
      actions.className = 'actions';
      if (reportUrl) { actions.appendChild(link('Report', reportUrl + s.student_id, 'alt')); }
      if (canEdit && editUrl) { actions.appendChild(link('Edit', editUrl + s.student_id, '')); }
      tr.appendChild(actions);
      tbody.appendChild(tr);
    }
  }

  function search() {
    var id = ++latest;
    if (status) { status.textContent = 'Searching…'; }
    fetch(endpoint + '&q=' + encodeURIComponent(input.value.trim()), { headers: { 'Accept': 'application/json' } })
      .then(function (response) {
        if (!response.ok) { throw new Error('HTTP ' + response.status); }
        return response.json();
      })
      .then(function (data) {
        if (id !== latest) { return; }
        render(data.students);
        if (status) { status.textContent = data.count + ' student(s) found.'; }
      })
      .catch(function () {
        if (status) { status.textContent = 'Search failed. Please try again.'; }
      });
  }

  input.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(search, 250);   // wait until the user stops typing
  });
});
