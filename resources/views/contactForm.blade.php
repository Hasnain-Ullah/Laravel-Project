<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow rounded">
          <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-2 mt-4">Contact Us Today!</h4>
          </div>
          <div class="card-body">
            <form action="#" method="POST" id="contact_form">

              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">First Name</label>
                  <input type="text" name="first_name" class="form-control" placeholder="First Name">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Last Name</label>
                  <input type="text" name="last_name" class="form-control" placeholder="Last Name">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="E-Mail Address">
              </div>

              <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="(845)555-1212">
              </div>

              <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" placeholder="Address">
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">City</label>
                  <input type="text" name="city" class="form-control" placeholder="City">
                </div>
                <div class="col-md-6">
                  <label class="form-label">State</label>
                  <select name="state" class="form-select">
                    <option value="">Select your state</option>
                    <option>Alabama</option>
                    <option>Alaska</option>
                    <option>Arizona</option>
                    <option>California</option>
                    <!-- You can add more as needed -->
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Zip Code</label>
                <input type="text" name="zip" class="form-control" placeholder="Zip Code">
              </div>

              <div class="mb-3">
                <label class="form-label">Website or Domain</label>
                <input type="text" name="website" class="form-control" placeholder="Website or domain name">
              </div>

              <div class="mb-3">
                <label class="form-label">Do you have hosting?</label><br>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="hosting" value="yes" id="hostingYes">
                  <label class="form-check-label" for="hostingYes">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="hosting" value="no" id="hostingNo">
                  <label class="form-check-label" for="hostingNo">No</label>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Project Description</label>
                <textarea class="form-control" name="comment" rows="4" placeholder="Tell us about your project..."></textarea>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Send Message</button>
              </div>

              <div class="alert alert-success mt-3 d-none" role="alert" id="success_message">
                ✅ Thank you for contacting us. We will get back to you shortly.
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
