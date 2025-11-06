// script.js
$(document).ready(function(){
  $('#regForm').on('submit', function(e){
    // simple client-side check for resume size and type
    var fileInput = $('input[name="resume"]')[0];
    if(fileInput.files.length > 0) {
      var file = fileInput.files[0];
      if(file.size > 2 * 1024 * 1024) { // 2MB
        alert('Resume size should be <= 2 MB');
        e.preventDefault();
        return false;
      }
      if(file.type !== 'application/pdf') {
        alert('Resume must be a PDF file.');
        e.preventDefault();
        return false;
      }
    }
    // allow form submit — server will validate too
  });
});
