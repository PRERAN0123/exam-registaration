$(function () {
  const $form = $('#regForm');

  function showErrors(errors) {
    $.each(errors, function (field, message) {
      $form.find('[name="' + field + '"]').closest('label').addClass('invalid').find('small').text(message);
    });
    $form.find('.invalid').first().find('input, select, textarea').trigger('focus');
  }

  function clearErrors() {
    $form.find('.invalid').removeClass('invalid');
    $form.find('small, #formError').text('');
  }

  function validate() {
    const errors = {};
    $form.find('input, select, textarea').each(function () {
      const empty = this.type === 'checkbox' ? !this.checked : !$.trim(this.value);
      if (empty) errors[this.name] = this.type === 'checkbox' ? 'Tick this box to continue.' : 'Fill in this field.';
    });
    const val = name => $.trim($form.find('[name="' + name + '"]').val());
    if (val('email') && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val('email'))) errors.email = 'Enter a valid email address.';
    if (val('phone') && !/^\+?\d{10,14}$/.test(val('phone'))) errors.phone = 'Enter 10 to 14 digits, no spaces.';
    return errors;
  }

  $form.on('submit', function (e) {
    e.preventDefault();
    clearErrors();
    const errors = validate();
    if (!$.isEmptyObject(errors)) return showErrors(errors);

    const $button = $form.find('button').prop('disabled', true);
    $.ajax({ url: 'submit.php', method: 'POST', data: $form.serialize(), dataType: 'json' })
      .done(function (res) {
        $('#ref').text(res.reference);
        $('#time').text(res.submittedAt);
        $('#details').empty();
        $.each(res.data, function (label, value) {
          // .text() keeps user input from being run as HTML
          $('<tr>').append($('<th scope="row">').text(label), $('<td>').text(value)).appendTo('#details');
        });
        $form.hide();
        $('#result').prop('hidden', false).trigger('focus');
      })
      .fail(function (xhr) {
        if (xhr.responseJSON && xhr.responseJSON.errors) showErrors(xhr.responseJSON.errors);
        else $('#formError').text('The application was not sent. Check your connection and try again.');
      })
      .always(function () { $button.prop('disabled', false); });
  });

  $('#print').on('click', () => window.print());
  $('#again').on('click', function () {
    $form[0].reset();
    $('#result').prop('hidden', true);
    $form.show();
  });
});
