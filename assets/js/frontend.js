(function(){
  function byClass(root, cls){ return root.getElementsByClassName(cls)[0]; }

  function isMobile() {
    return /Android|iPhone|iPad|iPod|Opera Mini|IEMobile|WPDesktop/i.test(navigator.userAgent);
  }

  function initForm(wrapper){
    var btn = wrapper.querySelector('.hwb-submit-btn');
    if(!btn) return;

    btn.addEventListener('click', function(e){
      e.preventDefault();
      var date = byClass(wrapper, 'hwb-date') ? byClass(wrapper, 'hwb-date').value : '';
      var nights = byClass(wrapper, 'hwb-nights') ? byClass(wrapper, 'hwb-nights').value : '';
      var adults = byClass(wrapper, 'hwb-adults') ? byClass(wrapper, 'hwb-adults').value : '';
      var children = byClass(wrapper, 'hwb-children') ? byClass(wrapper, 'hwb-children').value : '';
      var rooms = byClass(wrapper, 'hwb-rooms') ? byClass(wrapper, 'hwb-rooms').value : '';

      var number = (typeof HWB !== 'undefined' && HWB.wa) ? HWB.wa : '';
      var prefix = (typeof HWB !== 'undefined' && HWB.prefix) ? HWB.prefix : 'Hello, I want to check availability:';

      if(!number){
        alert('WhatsApp number is not configured. Please set it in Settings → WhatsApp Booking.');
        return;
      }
      if(!date){
        alert('Please select a date.');
        return;
      }

      var msg = prefix + '\n' +
        'Date: ' + date + '\n' +
        nights + '\n' +
        adults + '\n' +
        children + '\n' +
        rooms;

      var url;
      if (isMobile()) {
        // Mobile → use wa.me so it opens app
        url = 'https://wa.me/' + encodeURIComponent(number) + '?text=' + encodeURIComponent(msg);
      } else {
        // Desktop → force WhatsApp Web
        url = 'https://web.whatsapp.com/send?phone=' + encodeURIComponent(number) + '&text=' + encodeURIComponent(msg);
      }

      window.open(url, '_blank');
    });
  }

  function ready(fn){
    if(document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function(){
    document.querySelectorAll('.hwb-wrap').forEach(initForm);
  });
})();
