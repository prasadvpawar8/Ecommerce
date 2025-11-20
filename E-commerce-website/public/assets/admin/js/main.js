// Import jQuery and Bootstrap
import $ from "jquery"
import bootstrap from "bootstrap"

$(document).ready(() => {
  // Initialize tooltips
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl))

  // Confirm delete
  $(".delete-btn").on("click", (e) => {
    if (!confirm("Are you sure you want to delete this item?")) {
      e.preventDefault()
    }
  })

  // Active nav link
  var currentLocation = location.pathname
  $(".sidebar .nav-link").each(function () {
    var $this = $(this)
    if ($this.attr("href") === currentLocation) {
      $this.addClass("active")
    }
  })
})
