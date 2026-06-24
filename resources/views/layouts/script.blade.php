  <script data-navigate-once src="{{ asset('adminlte3/plugins/jquery/jquery.min.js') }}"></script>
  <script data-navigate-once src="{{ asset('adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script data-navigate-once src="{{ asset('adminlte3/dist/js/adminlte.min.js') }}"></script>
  <script>
    function fillEditUserModal(button) {
      if (!window.jQuery || !document.getElementById('formEditUser')) {
        return;
      }

      var $ = window.jQuery;
      $('#formEditUser').attr('action', button.getAttribute('data-url'));
      $('#editUserId').val(button.getAttribute('data-id'));
      $('#editNama').val(button.getAttribute('data-nama'));
      $('#editEmail').val(button.getAttribute('data-email'));
      $('#editRole').val(button.getAttribute('data-role'));
    }

    function bindEditUserModal() {
      if (!window.jQuery) {
        return;
      }

      $(document).off('click.userEdit', '[data-target="#modalEditUser"][data-url]');
      $(document).on('click.userEdit', '[data-target="#modalEditUser"][data-url]', function () {
        fillEditUserModal(this);
      });
    }

    bindEditUserModal();
    document.addEventListener('livewire:navigated', bindEditUserModal);
  </script>