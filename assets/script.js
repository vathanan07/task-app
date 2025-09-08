
document.addEventListener('DOMContentLoaded', function () {
    //for  Confirm the delete
    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', function (e) {
        if (!confirm('Are you sure you want to delete this task?')) {
          e.preventDefault();
        }
      });
    });
  
    // Toggle complete via AJAX
    document.querySelectorAll('.toggle-complete').forEach(chk => {
      chk.addEventListener('change', function () {
        const id = this.dataset.id;
        const form = new FormData();
        form.append('id', id);
  
        fetch('toggle.php', { method: 'POST', body: form })
          .then(r => r.json())
          .then(data => {
            if (!data.success) {
              alert('Error: ' + (data.msg || 'Unable to update'));
              location.reload();
            } else {
              // simple visual feedback by reloading (keeps code simple)
              location.reload();
            }
          })
          .catch(err => {
            alert('Network error');
            location.reload();
          });
      });
    });
  
    // client-side required validation for create form
    const createForm = document.getElementById('createForm');
    if (createForm) {
      createForm.addEventListener('submit', function (e) {
        const title = createForm.querySelector('[name="title"]').value.trim();
        if (!title) {
          e.preventDefault();
          alert('Title is required.');
        }
      });
    }
  });
  