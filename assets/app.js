
document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('form[data-validate]').forEach(form=>{
  form.addEventListener('submit',e=>{
   let valid=true;
   form.querySelectorAll('[required]').forEach(field=>{
    field.setCustomValidity('');
    if(!field.value.trim()){field.setCustomValidity('Please complete this field.');valid=false;}
    if(field.type==='email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)){field.setCustomValidity('Enter a valid email address.');valid=false;}
   });
   if(!valid){e.preventDefault();form.reportValidity();}
  });
 });
});
