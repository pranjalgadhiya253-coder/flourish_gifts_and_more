//search filter (jquery)
$(document).ready(function () {
    $("input[type='text']").on("keyup", function () {
        var value = $(this).val().toLowerCase();

        $(".product_box").filter(function () {
            $(this).toggle($(this).find(".product-name").text().toLowerCase().indexOf(value) > -1);
        });
    });
});

//cart page tab2 change phone address
$("#updateuserphoneopenform").click(function(){
  $("#updateuserphoneform").slideToggle();
});

$("#updateuseraddressopenform").click(function(){
  $("#updateuseraddressform").slideToggle();
});




//orders page cancel confirmation
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".order-cancel-button").forEach(button => {
        button.addEventListener("click", function () {
            const orderId = this.closest("form").id.split("-")[1]; 
            const reasonSection = document.getElementById(`cancelReasonSection-${orderId}`);
            reasonSection.style.display = "block"; 
        });
    });

    document.querySelectorAll("input[name='cancel_reason']").forEach(radio => {
        radio.addEventListener("change", function () {
            const orderId = this.closest("form").id.split("-")[1]; 
            const hiddenInput = document.getElementById(`selected_reason_${orderId}`);
            const confirmButton = document.querySelector(`#cancelReasonSection-${orderId} .confirm-cancel-button`);

            hiddenInput.value = this.value; 
            confirmButton.disabled = false; 
        });
    });
});


//return order frontend button
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".order-return-button").forEach(button => {
        button.addEventListener("click", function () {
            const orderId = this.closest("form").id.split("-")[1]; 
            const reasonSection = document.getElementById(`returnReasonSection-${orderId}`);
            reasonSection.style.display = "block"; 
        });
    });

    document.querySelectorAll("input[name='return_reason']").forEach(radio => {
        radio.addEventListener("change", function () {
            const orderId = this.closest("form").id.split("-")[1]; 
            const hiddenInput = document.getElementById(`selected_reason_${orderId}`);
            const upiSection = document.getElementById(`upiIdSection-${orderId}`);
            const confirmButton = upiSection.querySelector(".confirm-return-button");

            hiddenInput.value = this.value;
            upiSection.style.display = "block"; 
            confirmButton.disabled = false; 
        });
    });
});





//orders page view details
function toggleDetails(element) {
    const details = element.nextElementSibling;
    if (details.style.display === "none") {
        details.style.display = "block";
        element.innerText = "Hide Details ▲";
    } else {
        details.style.display = "none";
        element.innerText = "View Details ▼";
    }
}

//cart page tabs 
function showTab(tabIndex) {
    // If the user is on Tab 3 and reloads, reset to Tab 1
    if (localStorage.getItem('activeTab') == 3 && tabIndex == 3) {
        tabIndex = 1;
    }

    localStorage.setItem('activeTab', tabIndex);

    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });

    document.getElementById('tab' + tabIndex).classList.add('active');
}

document.addEventListener("DOMContentLoaded", function () {
    let activeTab = localStorage.getItem('activeTab') || 1;

    // If the stored tab is 3, reset it to 1 on page reload
    if (activeTab == 3) {
        activeTab = 1;
        localStorage.setItem('activeTab', 1);
    }

    showTab(activeTab);
});



//order page loader
function redirectToOrders(showLoader) {
    if (showLoader) {
        sessionStorage.setItem('showOrdersLoader', 'true'); // Enable orders loader
    } else {
        sessionStorage.removeItem('showOrdersLoader'); // Disable orders loader
    }
    window.location.href = 'orders'; // Change to your actual orders page route
}

document.addEventListener("DOMContentLoaded", function () {
    const mainLoader = document.getElementById('loader'); 
    const ordersLoader = document.getElementById('orders-loader');

    // Handle Orders Loader
    if (sessionStorage.getItem('showOrdersLoader') === 'true') {
        if (ordersLoader) {
            ordersLoader.style.display = 'flex'; 
        }
        sessionStorage.removeItem('showOrdersLoader');
    } else {
        if (ordersLoader) {
            ordersLoader.style.display = 'none';
        }
    }
});



//tab3 for upi option
document.addEventListener("DOMContentLoaded", function () {
    let upiRadio = document.querySelector('input[value="UPI"]');
    let codRadio = document.querySelector('input[value="COD"]');
    let generateOR = document.querySelector('.generate_OR');
    let continueButton = document.querySelector('.payment-submit-button');
    let codOption = codRadio.parentElement;

    function toggleFields() {
        if (upiRadio.checked) {
            generateOR.style.display = "block";
            codOption.style.display = "block"; 
            continueButton.style.display = "none"; 
        } else if (codRadio.checked) {
            generateOR.style.display = "none";
            codOption.style.display = "block"; 
            continueButton.style.display = "block";
        } else {
            generateOR.style.display = "none";
            codOption.style.display = "block";
            continueButton.style.display = "none";
        }
    }

    upiRadio.addEventListener("change", toggleFields);
    codRadio.addEventListener("change", toggleFields);

    toggleFields();
});

//user display link who work on phone
function showUPILink(event, upiUrl) {
    event.preventDefault();
    document.getElementById("upiText").innerText = upiUrl;
}

//Blog search filter (jquery)
$(document).ready(function () {
    $("input[type='text']").on("keyup", function () {
        var value = $(this).val().toLowerCase();

        $(".blog_section").filter(function () {
            $(this).toggle($(this).find(".blog_title").text().toLowerCase().indexOf(value) > -1);
        });
    });
});


/*start home page slider*/
let slideIndex = 0;
const slides = document.getElementsByClassName("slide");

function showSlide(n) {
  if (n >= slides.length) {
    slideIndex = 0;  
  }
  if (n < 0) {
    slideIndex = slides.length - 1; 
  }

for (let i = 0; i < slides.length; i++) {
  slides[i].classList.remove("active");
    }
  slides[slideIndex].classList.add("active");
}

setInterval(function() {
  slideIndex++;  
  showSlide(slideIndex);
}, 6000); 
  
function prevSlide() {
  slideIndex--; 
  showSlide(slideIndex);
}

function nextSlide() {
  slideIndex++; 
  showSlide(slideIndex);
}

showSlide(slideIndex);
/*end home page slider*/


// ***********************************************
//popular product slider

const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const slider = document.querySelector('.slider');
const slide = document.querySelectorAll('.popural-product-slide');
const slidesPerView = 3; 

let currentIndex = 0;
const totalSlides = slide.length;

function updateSliderPosition() {
    const offset = -(currentIndex * 100 / slidesPerView); 
    slider.style.transform = `translateX(${offset}%)`;
}

// Show the first set of 3 images initially
updateSliderPosition();

// Next button click event
nextBtn.addEventListener('click', () => {
    if (currentIndex < totalSlides - slidesPerView) {
        currentIndex++;
    } else {
        currentIndex = 0; 
    }
    updateSliderPosition();
});

// Previous button click event
prevBtn.addEventListener('click', () => {
    if (currentIndex > 0) {
        currentIndex--;
    } else {
        currentIndex = totalSlides - slidesPerView;
    }
    updateSliderPosition();
});

// ***********************************************
//cart page 

// Function to handle both increase and decrease actions
function changeQuantity(itemId, action) {
    // Get the current quantity of the item
    var quantityElement = document.getElementById('quantity-' + itemId);
    var currentQuantity = parseInt(quantityElement.innerText);

    // Check the action (increase or decrease)
    if (action === 'increase') {
        currentQuantity++;
    } else if (action === 'decrease' && currentQuantity > 1) {
        currentQuantity--;
    }

    // Update the quantity on the page
    quantityElement.innerText = currentQuantity;
}

   // Prevent default form submission for increasing and decreasing quantity
        document.querySelectorAll('.inline-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                let formId = form.id; 
                let itemId = formId.split('-')[2];

                // Submit the form using JavaScript
                form.submit();

            });
        });


//upi popup
function openUPIPopup() {
        document.getElementById("upiPopup").style.display = "block";
    }

    function closeUPIPopup() {
        document.getElementById("upiPopup").style.display = "none";
    }

    function confirmOrder() {
        let upiId = document.getElementById("userUpiId").value;
        if (upiId.trim() === "") {
            alert("Please enter your UPI ID!");
            return;
        }
        closeUPIPopup();
    }

    function updateStatus() {
        let paymentStatus = document.getElementById("payment_status");
        let upiRadio = document.querySelector('input[value="UPI"]');
        let codRadio = document.querySelector('input[value="COD"]');

        if (upiRadio.checked) {
            paymentStatus.value = "pending";
        } else if (codRadio.checked) {
            paymentStatus.value = "confirm";
        }
    }