const range = document.getElementById('votoUscita');
const rangeV = document.getElementById('rangeV');
const newValue = Number((range.value - range.min) * 100 / (range.max - range.min));

range.addEventListener('input', function(){
  let newValue = Number( (range.value - range.min) * 100 / (range.max - range.min) );
  rangeV.innerHTML = range.value;
});