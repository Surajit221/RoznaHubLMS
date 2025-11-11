$(document).ready(function () {

  // quizz area start
  $("#quizzbtn").click(function () {
    $("#startQuizzlist").slideToggle();
  });
  //quizz area end
  // user details nav
  $("#userDetailsnav ul li").click(function () {
    $("#userDetailsnav ul li").removeClass("active");
    $(this).addClass("active");
  });

  // answer option select
  $('.option_content').click(function () {
    $(this).addClass('active');
    $('.option_content').not(this).removeClass('active');
  });
  $('.select_item').click(function () {
    $(this).addClass('selected');
    $('.select_item').not(this).removeClass('selected');
  });
  //description button
  $(".descriptionbtn").click(function () {
    $("#sDescription").show();
    $("#dDescription").show();
    $("#sSettings").hide();
    $("#dSettings").hide();

  });

  // on of button area
//   $(".onOfbtn").click(function () {
//     $(this).toggleClass("on");
//   });

  // congratulations area close
  $(".congratulations_area_close").click(function () {
    $(".congratulations_model_content").fadeOut();
    $(".full-congratulations_area").fadeOut();
    $(".rain-container").fadeOut();
  });
  // Toggle dropdown on clicking the .user_information_area
  $(".user_information_area").on("click", function (e) {
    e.stopPropagation(); // Prevents the click event from propagating to document
    $(".user_dropdown_area").toggle(); // Toggles the dropdown visibility
    $(".timer-music-area").hide();
  });

  // play music
//   let isPlaying = false;
//   var audioP = null;
//   $("#playBtn").click(function () {
//     if (!isPlaying) {
//       // Start the animation by adding the class
//       $('#musicAnimation').addClass('spin-animation');
//       isPlaying = true;
//       $(".pushicon").show();
//       $(".playicon").hide();
//       au = $('#customSelect').val();
//       audio = new Audio(au);
//       audio.play();
//     } else {
//       // Stop the animation by removing the class
//       $('#musicAnimation').removeClass('spin-animation');
//       isPlaying = false;
//       $(".pushicon").hide();
//       $(".playicon").show();
//       audio.pause();
//     }
//   });

  // Hide dropdown when clicking outside of the dropdown area
  $(document).on("click", function (e) {
    if (
      !$(e.target).closest(".user_dropdown_area, .user_information_area").length
    ) {
      $(".user_dropdown_area").hide(); // Hides the dropdown
    }
  });

  // Prevent the dropdown from closing when clicking inside the .user_dropdown_area
  $(".user_dropdown_area").on("click", function (e) {
    e.stopPropagation(); // Prevents the click event from propagating to document
  });

  // Toggle dropdown on clicking the top_play_area
  $(".top_play_area").on("click", function (e) {
    e.stopPropagation(); // Prevents the click event from propagating to document
    $(".timer-music-area").toggle(); // Toggles the dropdown visibility
    $(".user_dropdown_area").hide();
  });

  // Hide dropdown when clicking outside of the dropdown area
  $(document).on("click", function (e) {
    if (!$(e.target).closest(".user_dropdown_area, .top_play_area").length) {
      $(".timer-music-area").hide(); // Hides the dropdown
     // $(".timer-music-area2").hide(); // Hides the dropdown
    }
  });

  // Prevent the dropdown from closing when clicking inside the .user_dropdown_area
  $(".timer-music-area").on("click", function (e) {
    e.stopPropagation(); // Prevents the click event from propagating to document
  });
  $(".timer-music-area2").on("click", function (e) {
    e.stopPropagation(); // Prevents the click event from propagating to document
  });

  // spinner area
//   const wheelCanvas = document.getElementById('wheelCanvas');
//   const ctx = wheelCanvas.getContext('2d');
//   const spinButton = document.getElementById('spinButton');
//   let spinning = false;
//   let currentRotation = 0;
//   let totalRotation = 0;
//   let spinSpeed = 0;

//   const slots = [

//     { text: "Prize 1", color: "#FFEEE4" },
//     { text: "Prize 2", color: "#FFC5BF" },
//     { text: "Prize 3", color: "#FFEEE4" },
//     { text: "Prize 4", color: "#DCBAFE" },
//     { text: "Prize 5", color: "#DCBAFE" },
//     { text: "Prize 6", color: "#DCBAFE" },
//     { text: "Prize 7", color: "#DCBAFE" }
//   ];
//   const numSegments = slots.length;
//   let currentAngle = 0;
//   // Function to draw the wheel
//   function drawWheel(rotationOffset = 0) {
//     const numberOfSlots = slots.length;
//     const anglePerSlot = (2 * Math.PI) / numberOfSlots;
//     const radius = wheelCanvas.width / 2;

//     // slots.forEach((slot, index) => {
//     //   const startAngle = index * anglePerSlot + rotationOffset;
//     //   const endAngle = startAngle + anglePerSlot;

//     //   // Draw the slot
//     //   ctx.beginPath();
//     //   ctx.moveTo(radius, radius);
//     //   ctx.arc(radius, radius, radius, startAngle, endAngle);
//     //   ctx.fillStyle = slot.color;
//     //   ctx.fill();
//     //   ctx.closePath();

//     //   // Draw the text in each slot
//     //   ctx.save();
//     //   ctx.translate(radius, radius);
//     //   ctx.rotate(startAngle + anglePerSlot / 2); // Rotate the text to align with the slot
//     //   ctx.textAlign = "right";
//     //   ctx.fillStyle = "#000"; // Text color
//     //   ctx.font = "bold 16px sans-serif";
//     //   ctx.fillText(slot.text, radius - 20, 10); // Adjust the position
//     //   ctx.restore();
//     // });

//     slots.forEach((slot, index) => {
//         ctx.beginPath();
//         ctx.moveTo(wheelCanvas.width / 2, wheelCanvas.height / 2);
//         ctx.arc(
//             radius, radius, radius,
//             currentAngle + index * anglePerSlot,
//             currentAngle + (index + 1) * anglePerSlot
//         );
//         ctx.fillStyle = slot.color;
//         ctx.fill();
//         // ctx.stroke();

//         // Add text
//         ctx.save();
//         ctx.translate(radius, radius);
//         ctx.rotate(currentAngle + (index + 0.5) * anglePerSlot);
//         ctx.textAlign = "right";
//         ctx.fillStyle = "#000";
//         ctx.font = "bold 16px sans-serif";
//         ctx.fillText(slot.text, radius - 10, 10); // Adjust the position
//         ctx.restore();
//     });
//   }

//   // Initial wheel drawing on page load
//   drawWheel();

//   spinButton.addEventListener('click', function () {
//     if (!spinning) {
//       startSpinning();
//     }

//   });

//   function startSpinning() {
//     spinning = true;
//     spinButton.innerText = 'Spinning...';

//     // // Reset rotation values
//     // currentRotation = 0;

//     // // Hide congratulatory elements at the start of the spin
//     // $('.congratulations_model_content').hide();
//     // $('.full-congratulations_area').hide();
//     // $('.rain-container').hide();

//     // // // Randomize the number of spins and stop angle
//     // const minSpins = Math.random() * 360 + 720; // Minimum 4 full spins
//     // const randomAdditionalSpins = Math.random() * 2; // Add between 0 to 2 extra spins
//     // const randomSlotIndex = Math.floor(Math.random() * slots.length); // Random slot index to stop at
//     // const randomStopAngle = randomSlotIndex * (360 / slots.length); // Angle for the random slot stop

//     // totalRotation = 360 * (minSpins + randomAdditionalSpins) + randomStopAngle; // Total rotation including random full spins and stop angle
//     // spinSpeed = 25; // Initial spin speed, higher value for faster initial speed

//     // // // Start the animation
//     // requestAnimationFrame(animateSpin);



//     let randomSpin = Math.random() * 360 + 720; // Random angle with extra spins
//     let spinTime = Math.floor(Math.random() * (9000 - 4000 + 1)) + 4000; // Spin duration in milliseconds
//     let startTime = null;
//     console.log(spinTime);

//             function spin(timestamp) {
//                 if (!startTime) startTime = timestamp;
//                 let progress = timestamp - startTime;
//                 let angle = easeOut(progress, 0, randomSpin, spinTime);
//                 currentAngle = (angle * Math.PI) / 180;
//                 ctx.clearRect(0, 0, wheelCanvas.width, wheelCanvas.height);
//                 drawWheel();

//                 if (progress < spinTime) {
//                     requestAnimationFrame(spin);
//                 } else {
//                     spinning = false;
//                     // Calculate prize
//                     let normalizedAngle = (randomSpin % 360 + 360) % 360;
//                     // let normalizedAngle = (currentAngle * (180 / Math.PI)) % 360;
//                     // if (normalizedAngle < 0) normalizedAngle += 360;
//                     let winningSegment = Math.floor((360 - normalizedAngle) / (360 / numSegments)) % numSegments;
//                     console.log(winningSegment);
//                     //alert(`You won: ${slots[winningSegment].text}`);
//                     $('#winner_name').text(slots[winningSegment].text);
//                     spinning = false;
//                     spinButton.innerText = 'Spin';

//                     // Show congratulatory elements after spinning ends
//                     $('.congratulations_model_content').fadeIn(1000);
//                     $('.full-congratulations_area').fadeIn(1000);
//                     $('.rain-container').fadeIn(1000);
//                 }
//             }

//             requestAnimationFrame(spin);

//   }

//   function easeOut(t, b, c, d) {
//     t /= d;
//     t--;
//     return c * (t * t * t + 1) + b;
// }

  function animateSpin() {
    // Spin the wheel while slowing down
    if (spinSpeed > 0.1) {
      currentRotation += spinSpeed;
      spinSpeed *= 0.97; // Gradually slow down the spin

      // Convert current rotation to radians for the canvas rotation
      const rotationInRadians = (currentRotation * Math.PI) / 180;

      // Clear the canvas and redraw the wheel with the new rotation
      ctx.clearRect(0, 0, wheelCanvas.width, wheelCanvas.height);
      ctx.save();
      ctx.translate(wheelCanvas.width / 2, wheelCanvas.height / 2);
      ctx.rotate(rotationInRadians);
      ctx.translate(-wheelCanvas.width / 2, -wheelCanvas.height / 2);
      drawWheel();
      ctx.restore();

      // Request the next animation frame
      requestAnimationFrame(animateSpin);
    } else {
      // Once the spin is done, finalize the position
      stopSpinning();
    }
  }

  function stopSpinning() {
    spinning = false;
    spinButton.innerText = 'Spin';

    // Show congratulatory elements after spinning ends
    $('.congratulations_model_content').fadeIn(1000);
    $('.full-congratulations_area').fadeIn(1000);
    $('.rain-container').fadeIn(1000);

    // Ensure the wheel stops at the exact final position
    // currentRotation = totalRotation % 360;
    // drawWheel((currentRotation * Math.PI) / 180); // Finalize the wheel position
    // const normalizedAngle = currentRotation % 360;
    // const segment = Math.floor(normalizedAngle / 90) + 1;
    // console.log(segment);
  }


});

// volume area
document.addEventListener("DOMContentLoaded", () => {
  const range = document.querySelector(".volume input[type=range]");

  const barHoverBox = document.querySelector(".volume .bar-hoverbox");
  const fill = document.querySelector(".volume .bar .bar-fill");

  range.addEventListener("change", (e) => {
    console.log("value", e.target.value);
    var vol = e.target.value / 100;
    audio.volume = vol;
  });

  const setValue = (value) => {
    fill.style.width = value + "%";
    range.setAttribute("value", value);
    range.dispatchEvent(new Event("change"));
  };

  // Дефолт
  setValue(range.value);

  const calculateFill = (e) => {
    // Отнимаем ширину двух 15-пиксельных паддингов из css
    let offsetX = e.offsetX;

    if (e.type === "touchmove") {
      offsetX = e.touches[0].pageX - e.touches[0].target.offsetLeft;
    }

    const width = e.target.offsetWidth - 30;

    setValue(
      Math.max(
        Math.min(
          // Отнимаем левый паддинг
          ((offsetX - 15) / width) * 100.0,
          100.0
        ),
        0
      )
    );
  };

  let barStillDown = false;

  barHoverBox.addEventListener(
    "touchstart",
    (e) => {
      barStillDown = true;

      calculateFill(e);
    },
    true
  );

  barHoverBox.addEventListener(
    "touchmove",
    (e) => {
      if (barStillDown) {
        calculateFill(e);
      }
    },
    true
  );

  barHoverBox.addEventListener(
    "mousedown",
    (e) => {
      barStillDown = true;

      calculateFill(e);
    },
    true
  );

  barHoverBox.addEventListener("mousemove", (e) => {
    if (barStillDown) {
      calculateFill(e);
    }
  });

  barHoverBox.addEventListener("wheel", (e) => {
    const newValue = +range.value + e.deltaY * 0.5;

    setValue(Math.max(Math.min(newValue, 100.0), 0));
  });

  document.addEventListener(
    "mouseup",
    (e) => {
      barStillDown = false;
    },
    true
  );

  document.addEventListener(
    "touchend",
    (e) => {
      barStillDown = false;
    },
    true
  );
});


// flower rain

const Confettiful = function (el) {
  this.el = el;
  this.containerEl = null;

  this.confettiFrequency = 3;
  this.confettiColors = ['#EF2964', '#00C09D', '#2D87B0', '#48485E', '#EFFF1D'];
  this.confettiAnimations = ['slow', 'medium', 'fast'];

  this._setupElements();
  this._renderConfetti();
};

Confettiful.prototype._setupElements = function () {
  const containerEl = document.createElement('div');
  const elPosition = this.el.style.position;

  if (elPosition !== 'relative' || elPosition !== 'absolute') {
    this.el.style.position = 'relative';
  }

  containerEl.classList.add('confetti-container');

  this.el.appendChild(containerEl);

  this.containerEl = containerEl;
};

Confettiful.prototype._renderConfetti = function () {
  this.confettiInterval = setInterval(() => {
    const confettiEl = document.createElement('div');
    const confettiSize = (Math.floor(Math.random() * 3) + 7) + 'px';
    const confettiBackground = this.confettiColors[Math.floor(Math.random() * this.confettiColors.length)];
    const confettiLeft = (Math.floor(Math.random() * this.el.offsetWidth)) + 'px';
    const confettiAnimation = this.confettiAnimations[Math.floor(Math.random() * this.confettiAnimations.length)];

    confettiEl.classList.add('confetti', 'confetti--animation-' + confettiAnimation);
    confettiEl.style.left = confettiLeft;
    confettiEl.style.width = confettiSize;
    confettiEl.style.height = confettiSize;
    confettiEl.style.backgroundColor = confettiBackground;

    confettiEl.removeTimeout = setTimeout(function () {
      confettiEl.parentNode.removeChild(confettiEl);
    }, 3000);

    this.containerEl.appendChild(confettiEl);
  }, 25);
};

window.confettiful = new Confettiful(document.querySelector('.js-container'));


