/* Bootstrap initializes auto-cycling via data-bs-ride. Offer an explicit pause control. */
const carouselElement = document.getElementById("featured-pets");
const pauseButton = document.getElementById("carousel-pause");
if (window.bootstrap && carouselElement && pauseButton) {
  const carousel = bootstrap.Carousel.getOrCreateInstance(carouselElement);
  let paused = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  function updatePlayback() {
    if (paused) carousel.pause();
    else carousel.cycle();
    pauseButton.textContent = paused ? "Play slideshow" : "Pause slideshow";
    pauseButton.setAttribute("aria-pressed", String(paused));
  }
  updatePlayback();
  pauseButton.addEventListener("click", () => {
    paused = !paused;
    updatePlayback();
  });
  // Keep an explicitly paused carousel paused after focus, hover, or manual navigation.
  carouselElement.addEventListener("slid.bs.carousel", () => {
    if (paused) carousel.pause();
  });
  carouselElement.addEventListener("mouseleave", () => {
    if (paused) carousel.pause();
  });
}
