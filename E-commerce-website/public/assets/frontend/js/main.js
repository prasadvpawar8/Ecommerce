// Import jQuery and Bootstrap
const $ = window.$
const bootstrap = window.bootstrap

$(document).ready(() => {
  // Initialize tooltips
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl))

  // Add to cart functionality
  $(".add-to-cart-btn").on("click", function () {
    var productId = $(this).data("product-id")
    var quantity = $("#quantity").val() || 1

    $.ajax({
      url: "/cart/add",
      type: "POST",
      data: {
        product_id: productId,
        quantity: quantity,
      },
      success: (response) => {
        if (response.success) {
          alert(response.message)
          updateCartCount()
        }
      },
      error: () => {
        alert("Error adding product to cart")
      },
    })
  })

  // Update cart count
  function updateCartCount() {
    $.ajax({
      url: "/cart/count",
      type: "GET",
      success: (response) => {
        $(".cart-count").text(response.count)
      },
    })
  }

  // Search functionality
  $("#search-form").on("submit", (e) => {
    e.preventDefault()
    var keyword = $("#search-input").val()
    if (keyword.length > 0) {
      window.location.href = "/search?q=" + encodeURIComponent(keyword)
    }
  })
})
