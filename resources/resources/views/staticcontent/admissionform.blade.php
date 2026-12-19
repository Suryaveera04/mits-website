<html lang="en">



<head>
    <meta charset="UTF-8">
    <title>MITS Admission Enquiry Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f0f4f8;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .form-wrapper {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            padding: 30px 35px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .form-wrapper h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            color: #333;
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: border 0.3s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background: #007bff;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }

        @media (max-width: 600px) {
            .form-wrapper {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="form-wrapper">
        <form action="https://formsubmit.co/pro@mits.ac.in" method="POST">
            <h2>MITS Admission Enquiry</h2>

            <label for="name">Full Name <span style="color: red;">*</span></label>
            <input type="text" id="name" name="Name" placeholder="Enter your full name" required>

            <!-- <label for="email">Email Address</label>
            <input type="email" id="email" name="Email" placeholder="abc@example.com" required> -->

            <label for="phone">Phone Number <span style="color: red;">*</span></label>
            <input type="tel" id="phone" name="Phone" placeholder="10-digit mobile number" pattern="[6-9]{1}[0-9]{9}"
                maxlength="10" required title="Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9">

            <label for="course">Interested Course / Program</label>
            <select id="course" name="Course" required>
                <option value="" disabled selected>Select a course</option>

                <option value="B.Tech – CSE">B.Tech - Computer Science & Engineering </option>
                <option value="B.Tech – CSE">B.Tech - Computer Science & Engineering (AI & Data Science) </option>
                <option value="B.Tech – CSE">B.Tech - Computer Science & Engineering (AI & ML) </option>
                <option value="B.Tech – CSE">B.Tech - Computer Science & Engineering (Cyber Security)</option>

                <option value="B.Tech – ECE">B.Tech - Electronics & Communication Engineering</option>
                <option value="B.Tech – Bioinformatics">B.Tech – Bioinformatics</option>
                <option value="B.Tech – Civil">B.Tech - Civil Engineering </option>
                <option value="B.Tech – Mechanical">B.Tech – Mechanical Engineering</option>
                <option value="B.Tech – EEE">B.Tech – Electrical & Electronics Engineering</option>
                <option value="B.Tech – BBA">BBA - Bachelor of Business Administration</option>
                <option value="B.Tech – BCA">BCA - Bachelor of Computer Applications </option>


                <option value="M.Tech">M.Tech - VLSI Design & Embedded Systems</option>
                <option value="M.Tech">M.Tech - Civil Engineering (Construction Engineering and Management) </option>
                <option value="M.Tech">M.Tech - Automation and Robotics </option>
                <option value="M.Tech">M.Tech - Electric Vehicle Technology</option>
                <option value="M.Tech">M.Tech - Computer Science & Engineering</option>
                <option value="M.Tech">M.Tech - Computer Science & Engineering (AI & ML)</option>
                <option value="MBA">MBA - Master of Business Administration</option>
                <option value="MBA">MCA - Master of Computer Applications</option>
                <!-- <option value="Other">Other</option> -->
            </select>

            <label for="message">Additional Message / Query</label>
            <textarea id="message" name="Message" rows="4" placeholder="Type your message here..." required></textarea>

            <!-- Optional Hidden Settings -->
            <input type="hidden" name="_captcha" value="false">
            <input type="hidden" name="_next" value="">

            <button type="submit">Submit Enquiry</button>
        </form>
    </div>



</body>

<!-- <form action="https://formsubmit.co/webmaster@mits.ac.in" method="POST">
            <h3>Admission Enquiry Form</h3>

            <input type="text" name="name" placeholder="Full Name" required><br>
            <input type="email" name="email" placeholder="Email Address" required><br>
            <input type="tel" name="phone" placeholder="Phone Number" required><br>
            <input type="text" name="course" placeholder="Interested Course" required><br>
            <textarea name="message" placeholder="Your Message / Query" rows="4" required></textarea><br>


            <input type="hidden" name="_captcha" value="false">
            <input type="hidden" name="_next" value="">

            <button type="submit" class="btn-submit" id="enquiry-form-submit">Submit</button>
        </form> -->