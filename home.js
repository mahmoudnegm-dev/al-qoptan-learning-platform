
///             backgrond              ///
particlesJS("particles-js", {
  "particles": {
    "number": {
      "value": 100,
      "density": { "enable": true, "value_area": 800 }
    },
    "color": {
      "value": "#00d1ff" 
    },
    "shape": {
      "type": "circle"
    },
    "opacity": {
      "value": 0.5,
      "random": false
    },
    "size": {
      "value": 3,
      "random": true
    },
    "line_linked": {
      "enable": true,
      "distance": 150,
      "color": "#00d1ff",
      "opacity": 0.3, 
      "width": 1
    },
    "move": {
      "enable": true,
      "speed": 2, 
      "direction": "none",
      "random": false,
      "straight": false,
      "out_mode": "out",
      "bounce": false
    }
  },
  "interactivity": {
    
    "detect_on": "window", 
    "events": {
      "onhover": {
        "enable": true,
        "mode": "repulse" 
      },
      "onclick": {
        "enable": true,
        "mode": "push"
      }
    },
    "modes": {
      "repulse": {
        "distance": 150,
        "duration": 0.4 
      }
    }
  },
  "retina_detect": true
});
///////////////
/////////// ////
// العدادد
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const counters = entry.target.querySelectorAll('.counter-number');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                let count = 0;
                const update = () => {
                    const inc = target / 100;
                    if (count < target) {
                        count += inc;
                        counter.innerText = Math.ceil(count);
                        setTimeout(update, 20);
                    } else {
                        counter.innerText = target;
                    }
                };
                update();
            });
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

const target = document.querySelector('.features-counters');
if (target) observer.observe(target);
///// ////////////
//enddddddddddd//
//carousel
let players = [];

// 1. تحميل API يوتيوب
if (!window.YT) {
    var tag = document.createElement('script');
    tag.src = "https://www.youtube.com/iframe_api";
    var firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
}

function onYouTubeIframeAPIReady() {
    const iframes = document.querySelectorAll('.yt-player');
    const carouselElement = document.querySelector('#captainCarousel');
    if (!carouselElement) return;

    const carouselInstance = new bootstrap.Carousel(carouselElement);

    // 2. إعداد مشغلات الفيديوهات
    iframes.forEach((iframe, index) => {
        players[index] = new YT.Player(iframe.id, {
            events: {
                'onStateChange': (event) => {
                    if (event.data === YT.PlayerState.PLAYING) {
                        carouselInstance.pause(); // وقف التقليب التلقائي
                    } else if (event.data === YT.PlayerState.PAUSED || event.data === YT.PlayerState.ENDED) {
                        carouselInstance.cycle(); // رجع التقليب التلقائي
                    }
                }
            }
        });
    });

    // 3. التريكة اللي طلبتها: لو الكاروسيل اتحرك (بإيد الطالب أو تلقائي) وقف كل الفيديوهات
    carouselElement.addEventListener('slide.bs.carousel', function () {
        players.forEach(player => {
            if (player && player.getPlayerState() === YT.PlayerState.PLAYING) {
                player.pauseVideo(); // وقف الفيديو فوراً
                console.log("تم إيقاف الفيديو لأن الكاروسيل تحرك 🛑");
            }
        });
    });
}

/* formmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm */
function formsend(event) {
    event.preventDefault(); 
    
    const form = event.target;
    const btn = form.querySelector('button');
    const scriptURL = "https://script.google.com/macros/s/AKfycbzh7D9uaBSIux6uzXEGGcCPjFoMpqhQFs-xCRgJV3LE2CaTwJFXIkGVo4p0K3xYavhf/exec";


    btn.innerText = "جاري الإرسال... 🚀";
    btn.style.opacity = "0.7";
    btn.disabled = true;

    fetch(scriptURL, {
        method: "POST",
        body: new FormData(form)
    })
    .then(response => {
        alert("تم التسجيل بنجاح! شكراً ليك يا بطل ⚓");
        form.reset();
    })
    .catch(error => {
        alert("حصل خطأ، اتأكد إن النت شغال كويس.");
        console.error('Error!', error.message);
    })
    .finally(() => {
  
        btn.innerText = "إرسال الرسالة";
        btn.style.opacity = "1";
        btn.disabled = false;
    });
}

