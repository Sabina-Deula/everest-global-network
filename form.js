<form id="consultancyForm" method="POST">
  <input type="hidden" name="_captcha" value="false">
  <input type="hidden" name="_subject" value="New Consultancy Application">
  <input type="hidden" name="_next" value="">

  <div class="field">
    <label for="name">Full Name</label>
    <input id="name" name="name" type="text" placeholder="e.g., Jiya Dutta" required>
  </div>

  <div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" placeholder="you@example.com" required>
  </div>

  <div class="field">
    <label for="phone">Phone</label>
    <input id="phone" name="phone" type="tel" placeholder="+977 98XXXXXXXX" required>
  </div>

  <div class="field">
    <label for="country">Preferred Country</label>
    <select id="country" name="country" required>
      <option value="" disabled selected>Select a country</option>
      <option value="Canada">Canada</option>
      <option value="United Kingdom">United Kingdom</option>
      <option value="Australia">Australia</option>
      <option value="United States">United States</option>
      <option value="India">India</option>
      <option value="Japan">Japan</option>
      <option value="New Zealand">New Zealand</option>
      <option value="Other">Other</option>
    </select>
  </div>

  <div class="field span-2">
    <label for="address">Address</label>
    <input id="address" name="address" type="text" placeholder="Street, City, Province/State, Postal Code" required>
  </div>

  <div class="field span-2">
    <label for="message">Your Message</label>
    <textarea id="message" name="message" rows="3" placeholder="Tell us your study goals or questions…"></textarea>
  </div>

  <div class="actions">
    <button class="btn btn-primary" type="submit">Submit Application</button>
    <button class="btn btn-outline" type="reset">Clear</button>
  </div>
</form>

<!-- Success message -->
<p id="successMsg" style="color:green; display:none; margin-top:10px;">
  ✅ Your application has been sent successfully!
</p>

<script>
document.getElementById('consultancyForm').addEventListener('submit', function(e) {
    e.preventDefault(); // stop normal form submission

    const form = e.target;
    const formData = new FormData(form);

    fetch("https://formsubmit.co/everestglobalnetwork@gmail.com", {
        method: "POST",
        body: formData
    })
    .then(response => {
        if (response.ok) {
            form.reset(); // clear inputs
            document.getElementById('successMsg').style.display = 'block'; // show message
            setTimeout(() => {
                document.getElementById('successMsg').style.display = 'none';
            }, 4000); // hide after 4 seconds
        } else {
            alert("❌ Something went wrong. Please try again.");
        }
    })
    .catch(error => {
        alert("❌ Error: " + error.message);
    });
});
</script>
