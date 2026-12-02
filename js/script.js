    // for toggle navigations

        menu_bar = document.querySelector('.toggle i');
        menu_box = document.querySelector('.nav');

        menu_bar.onclick = function () {
            menu_box.classList.toggle("show");
        };
      


        // for navbar active movement
    //  document.querySelectorAll('.nav ul li a').forEach(el => {
    //     el.onclick = () => {
    //         document.querySelectorAll('.nav ul li a').forEach(el => el.classList.remove('active'));
    //         el.classList.add('active');
    //     }
    // })




// for toggle navigations

        menu_bar = document.querySelector('.toggle i');
        menu_box = document.querySelector('.nav');

        menu_bar.onclick = function () {
            menu_box.classList.toggle("show");
        };



// on scroll function
        tip = document.querySelector(".up");

        window.addEventListener("scroll", () => {
            if (window.pageYOffset > 300) {
                tip.style.display= "block";
            }else {
                tip.style.display="none";
            }
        });


        // preload onload function
    function preload(){
        document.getElementById('preload').style.display="none";
    }

 // for service popup
       
       function openpopup(text) {
        document.getElementById('popupText').innerText = text;
        document.querySelector('.pop').style.display = 'block';
       }

       function closepopup(){
        document.querySelector('.pop').style.display = 'none';
       }

        window.onclick= function(event){
            let popup = document.querySelector('.pop');
            if (event.target == popup){
                popup.style.display = 'none';
            }
        }



        // for text typewriter

     const textElement = document.querySelector(".typewriter");
const words = ["seamless business transactions", "teaching services across Tech and AI", "Coding services", "Provides Innovative and sustainable foodchain solution","Agritech solution provider", "lover of science and technology"];
let wordIndex = 0;
let charIndex = 0;

function typeWriter() {
  if (wordIndex < words.length) {
    let currentWord = words[wordIndex];
    
    if (charIndex < currentWord.length) {
      textElement.textContent += currentWord.charAt(charIndex);
      charIndex++;
      setTimeout(typeWriter, 150); // Typing speed
    } else {
      // Word complete: Pause, then clear
      setTimeout(() => {
        textElement.textContent = "";
        charIndex = 0;
        wordIndex++;
        typeWriter();
      }, 1000); // Pause before clearing
    }
  } else {
    // Reset to start
    wordIndex = 0;
    typeWriter();
  }
}

document.addEventListener("DOMContentLoaded", typeWriter);

            
        // for active navigation link

//       $(document).ready(function () {
//     // Check if there's a saved active link in localStorage
//     let activeLink = localStorage.getItem("activeLink");

//     if (activeLink) {
//         $(".nav ul li a").removeClass("active"); // Remove active from all
//         $(`.nav ul li a[href$='${activeLink}']`).addClass("active"); // Set active from storage
//     }

//     // On anchor click, update active link and store it
//     $(".nav ul li a").click(function () {
//         $(".nav ul li a").removeClass("active"); // Remove active from all
//         $(this).addClass("active"); // Add active to clicked one
//         localStorage.setItem("activeLink", $(this).attr("href")); // Save active link
//     });
// });
$(document).ready(function () {
    // Check if there's a saved active link in localStorage
    let activeLink = localStorage.getItem("activeLink");

    if (activeLink) {
        $(".nav a").removeClass("active"); // Remove active from all
        $(`.nav a[href='${activeLink}']`).addClass("active"); // Set active from storage
    }

    // On anchor click, update active link and store it
    $(".nav a").click(function () {
        $(".nav a").removeClass("active"); // Remove active from all
        $(this).addClass("active"); // Add active to clicked one
        localStorage.setItem("activeLink", $(this).attr("href")); // Save active link
    });
});


