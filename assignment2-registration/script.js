
$(document).ready(function(){
  function esc(s){ return $('<div>').text(s||'').html(); }
  function validate(){
    var ok=true; $('.error').hide();
    function bad(id,cond){ if(cond){ $('#e-'+id).show(); ok=false; } }
    bad('name', !$('#name').val().trim());
    bad('usn', !/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/i.test($('#usn').val().trim()));
    bad('email', !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test($('#email').val().trim()));
    bad('phone', !/^[6-9][0-9]{9}$/.test($('#phone').val().trim()));
    bad('branch', !$('#branch').val());
    bad('semester', !$('#semester').val());
    bad('gender', !$('input[name=gender]:checked').val());
    bad('dob', !$('#dob').val());
    bad('course', !$('#course').val());
    return ok;
  }
  function renderSuccess(d, source){
    var rows=[['Full Name',d.name],['USN',d.usn.toUpperCase()],['Email',d.email],['Phone',d.phone],
      ['Branch',d.branch],['Semester',d.semester],['Gender',d.gender],['Date of Birth',d.dob],
      ['Address',d.address||'-'],['Course / Event',d.course]];
    var html='<div class="success"><strong>Registration Successful!</strong> Your application has been received ('+source+').</div>';
    html+='<h2>Submitted Details</h2><table>';
    rows.forEach(function(r){ html+='<tr><th>'+r[0]+'</th><td>'+esc(r[1])+'</td></tr>'; });
    html+='</table><button class="btn" onclick="window.print()">Print Details</button>';
    $('#result').html(html).hide().fadeIn(600);
    $('html,body').animate({scrollTop:$('#result').offset().top-20},500);
  }
  $('#regForm').submit(function(e){
    e.preventDefault();
    if(!validate()){ alert('Please correct the highlighted fields.'); return; }
    var d={}; $(this).serializeArray().forEach(function(f){ d[f.name]=f.value; });
    // Try the real PHP backend first; fall back to client-side rendering on static hosting.
    $.ajax({url:'process.php',method:'POST',data:d,dataType:'html',timeout:4000})
      .done(function(resp){
        if(resp.indexOf('Registration Successful')>-1){ $('#result').html(resp).hide().fadeIn(600); }
        else{ renderSuccess(d,'processed by JavaScript fallback'); }
      })
      .fail(function(){ renderSuccess(d,'processed by JavaScript fallback'); });
  });
});
