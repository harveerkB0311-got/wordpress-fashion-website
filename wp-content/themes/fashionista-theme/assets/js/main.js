document.addEventListener('DOMContentLoaded', function () {
  const cards = document.querySelectorAll('.card');

  cards.forEach(function (card) {
    card.addEventListener('mouseenter', function () {
      card.style.transform = 'translateY(-6px)';
      card.style.transition = '0.3s ease';
    });

    card.addEventListener('mouseleave', function () {
      card.style.transform = 'translateY(0)';
    });
  });
});
