$(function(){
  $('#bookingForm').submit(function(e){
    e.preventDefault();
    $.ajax({
      url: 'php/book_ticket.php',
      type: 'POST',
      data: $(this).serialize(),
      success: function(res){
        $('#result').html(res);
      }
    });
  });
});
