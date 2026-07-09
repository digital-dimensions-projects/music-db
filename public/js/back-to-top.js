const mybutton = document.getElementById("back-to-top");

window.onscroll = function () {
  if (
    document.body.scrollTop > 500 ||
    document.documentElement.scrollTop > 500
  ) {
    mybutton.style.display = "block";
  } else {
    mybutton.style.display = "none";
  }

  const footer = document.querySelector("footer");
  const footerRect = footer.getBoundingClientRect();
  const windowHeight = window.innerHeight;

  if (footerRect.top < windowHeight) {
    mybutton.style.bottom = `${footerRect.height + 50}px`; // 50px Abstand vom Footer
  } else {
    mybutton.style.bottom = "20px"; // Standardabstand
  }
};
