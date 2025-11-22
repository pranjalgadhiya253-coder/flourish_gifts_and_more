//search filter (jquery)
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});

$(".generate-btn").on("click", function () {
  const section = $(this).closest(".main-tables-frame-section");

  section.css({
    border: "2px solid #813d32",
    borderRadius: "3px"
  });

  section.find(".tables-frame").css({
    borderTop: "2px solid transparent",
    borderLeft: "2px solid transparent",
    borderRight: "2px solid transparent",
    borderBottom: "2px solid #813d32"
  });

  section.find(".admin-report-section").slideToggle();
});

//loder
window.addEventListener("load", function () {
    let loader = document.getElementById("loader");

    setTimeout(() => {
      loader.style.opacity = "0";
      setTimeout(() => {
        loader.style.display = "none";
      }, 1000); // 2s fade-out duration
    }, 1000); // Wait at least 1 full rotation (1s) before fading out
  });

//collection option
$(document).ready(function(){
  // Check if the slider was open previously
  if(localStorage.getItem('sliderState') === 'closed') {
    $("#panel").show();  // Make the panel visible if it was open
  }

  $("#flip").click(function(){
    // Toggle the panel
    $("#panel").slideToggle("slow");

    // Store the state of the panel in localStorage
    if ($("#panel").is(":visible")) {
      localStorage.setItem('sliderState', 'open');  // Save state as 'open'
    } else {
      localStorage.setItem('sliderState', 'closed');  // Save state as 'closed'
    }
  });
});


//collection sub menu option
$(document).ready(function(){
  // Check if the slider was open previously
  if(localStorage.getItem('sliderState') === 'open') {
    $("#sub_menupanel").show();  
  }

  $("#sub_menuflip").click(function(){
    // Toggle the panel
    $("#sub_menupanel").slideToggle("slow");

    if ($("#sub_menupanel").is(":visible")) {
      localStorage.setItem('sliderState', 'open');  
    } else {
      localStorage.setItem('sliderState', 'closed'); 
    }
  });
});


//form selected image display
function displayImage() {
            const input = document.getElementById('imageInput');
            const file = input.files[0];

            if (file) {
                const reader = new FileReader();

                // Set up a callback to display the image once it is loaded
                reader.onload = function(e) {
                    const img = document.getElementById('selectedImage');
                    img.src = e.target.result; // Set the image source to the file data
                    img.style.display = 'block'; // Make the image visible
                };

                // Read the image file
                reader.readAsDataURL(file);
            }
        }

//date and day for blog add new form
document.getElementById('date').addEventListener('input', function () {
const dateInput = document.getElementById('date').value;
if (dateInput) {
      const date = new Date(dateInput);
      const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
      const dayName = daysOfWeek[date.getDay()];
      document.getElementById('day').value = dayName;
    }
}); 


const startDate = document.getElementById('start-date');
  const endDate = document.getElementById('end-date');

  startDate.addEventListener('change', function () {
    endDate.min = this.value;
  });

  endDate.addEventListener('change', function () {
    startDate.max = this.value;
  });
