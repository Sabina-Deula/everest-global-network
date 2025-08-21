<!-- Google Fonts: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-color: #f0f0f0;
  }

  h2.section-heading {
    text-align: center;
    color: #003366; /* Everest Global Network color */
    font-size: 32px;
    margin: 30px 0 20px;
  }

  .carousel-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    overflow: hidden; /* masks the sliding content */
    position: relative;
  }

  .carousel-track {
    display: flex;
    align-items: stretch;
    will-change: transform;
    transition: transform 0.5s ease-in-out;
  }

  .college-slide {
    min-width: 320px;
    height: 200px;
    margin: 0 15px;           /* total horizontal gap = 30px */
    border-radius: 15px;
    background-size: cover;
    background-position: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    position: relative;
    cursor: pointer;
    transform: scale(0.95);
    transition: transform 0.3s ease;
    text-decoration: none;
    color: white;
  }

  .college-slide.active {
    transform: scale(1.05);
    z-index: 2;
  }

  .overlay {
    position: absolute;
    bottom: 0;
    background: rgba(0,0,0,0.6);
    width: 100%;
    padding: 10px;
    border-radius: 0 0 15px 15px;
  }

  .overlay h3 {
    margin: 0;
    font-size: 18px;
  }

  .overlay p {
    margin: 5px 0 0;
    font-size: 14px;
  }

  @media (max-width: 768px) {
    .college-slide {
      min-width: 250px;
      height: 160px;
    }
    .overlay h3 { font-size: 16px; }
    .overlay p { font-size: 12px; }
  }
</style>

<h2 class="section-heading">Colleges of India</h2>

<div class="carousel-wrapper">
  <div class="carousel-track" id="carousel">
    <!-- Slides -->
    <a href="https://www.du.ac.in" target="_blank" class="college-slide" style="background-image: url('https://images.hindustantimes.com/img/2021/09/01/550x309/b1fca652-aff2-11eb-a9a7-93aecb1414a1_1620628038748_1630495623154.jpg');">
      <div class="overlay">
        <h3>Delhi University</h3>
        <p>New Delhi</p>
      </div>
    </a>

    <a href="https://www.siu.edu.in" target="_blank" class="college-slide" style="background-image: url('https://zolostays.com/blog/wp-content/uploads/2025/05/Screenshot-2025-05-06-154408.jpg');">
      <div class="overlay">
        <h3>Symbiosis University</h3>
        <p>Pune</p>
      </div>
    </a>

    <a href="https://christuniversity.in" target="_blank" class="college-slide" style="background-image: url('https://zolostays.com/blog/wp-content/uploads/2025/05/Screenshot-2025-05-06-154408.jpg');">
      <div class="overlay">
        <h3>Christ University</h3>
        <p>Bangalore</p>
      </div>
    </a>

    <a href="https://www.amity.edu" target="_blank" class="college-slide" style="background-image: url('https://collegesgyan.com/wp-content/uploads/2024/03/Untitled-design-10-e1710144513893.webp');">
      <div class="overlay">
        <h3>Amity University</h3>
        <p>Noida</p>
      </div>
    </a>

    <a href="https://manipal.edu" target="_blank" class="college-slide" style="background-image: url('https://cipher.tagoreeducons.com/uploaded_images/58874Manipal%20Uni_%20Jaipur.jpg');">
      <div class="overlay">
        <h3>Manipal University</h3>
        <p>Karnataka</p>
      </div>
    </a>

    <a href="https://vit.ac.in" target="_blank" class="college-slide" style="background-image: url('https://vit.ac.in/wp-content/uploads/2023/06/banner7.webp');">
      <div class="overlay">
        <h3>VIT University</h3>
        <p>Vellore</p>
      </div>
    </a>

    <a href="https://www.iitb.ac.in" target="_blank" class="college-slide" style="background-image: url('https://media.assettype.com/freepressjournal/2024-06/ccf1c257-0eb6-4958-9fd7-cdd68c9fdce4/Credit___IIT_Bombay.jpeg');">
      <div class="overlay">
        <h3>IIT Bombay</h3>
        <p>Mumbai</p>
      </div>
    </a>
  </div>
</div>

<script>
  (function () {
    const track = document.getElementById('carousel');

    function cardWidth() {
      const first = track.querySelector('.college-slide');
      if (!first) return 0;
      const rect = first.getBoundingClientRect();
      // width + horizontal gap (0 15px margins = 30px gap)
      return rect.width + 30;
    }

    function setActive() {
      // remove old active and set active on first visible card
      track.querySelectorAll('.college-slide').forEach(el => el.classList.remove('active'));
      const first = track.querySelector('.college-slide');
      if (first) first.classList.add('active');
    }

    function slideOnce() {
      const step = cardWidth();
      if (!step) return;

      // animate one card to the left
      track.style.transition = 'transform 0.5s ease-in-out';
      track.style.transform = `translateX(-${step}px)`;

      const onEnd = () => {
        // move first card to the end
        track.appendChild(track.firstElementChild);
        // instantly reset position
        track.style.transition = 'none';
        track.style.transform = 'translateX(0)';
        // force reflow so the next transition works
        void track.offsetWidth;
        setActive();
        track.removeEventListener('transitionend', onEnd);
      };

      track.addEventListener('transitionend', onEnd, { once: true });
    }

    // initialize
    setActive();

    // auto slide every 3s
    let timer = setInterval(slideOnce, 3000);

    // pause on hover (optional but nice)
    track.addEventListener('mouseenter', () => clearInterval(timer));
    track.addEventListener('mouseleave', () => {
      timer = setInterval(slideOnce, 3000);
    });

    // keep things correct on resize
    window.addEventListener('resize', () => {
      // brief reset to avoid janky widths after resize
      track.style.transition = 'none';
      track.style.transform = 'translateX(0)';
      void track.offsetWidth;
      setActive();
    });
  })();
</script>
