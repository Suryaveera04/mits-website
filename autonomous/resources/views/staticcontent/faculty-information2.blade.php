@extends('layouts.app1')
@section('content')
        <!-- HTML Content Add-->

        <div class="inner-banner">

                <img src="https://mits.ac.in/public/uploads/ugc/inner-banner.jpg" alt="">

                <h1> Faculty Information</h1>

        </div>
        <!-- <div class="container">
                        <div class="faculty-table">
                                <table>
                                        <thead>
                                                <tr>
                                                        <th style="text-align:justify">S.No</th>
                                                        <th style="text-align:justify">Name of Faculty</th>
                                                        <th style="text-align:justify">Designation</th>
                                                        <th style="text-align:justify">Department</th>
                                                        <th style="text-align:justify">View Profile</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td style="text-align:justify">1</td>
                                                        <td style="text-align:justify">Dr. Dipankar Roy</td>
                                                        <td style="text-align:justify">Professor & Dean - School of Engineering</td>
                                                        <td style="text-align:justify">Civil Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">2</td>
                                                        <td style="text-align:justify">Dr. Vishal Singh Rawat</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Civil Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">3</td>
                                                        <td style="text-align:justify">Dr. Nunna Tagore Sai Priya</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Civil Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">4</td>
                                                        <td style="text-align:justify">Dr. C. Yuvaraj</td>
                                                        <td style="text-align:justify">Professor & Vice Chancellor (I/c)</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">5</td>
                                                        <td style="text-align:justify">Dr. P. Sivaiah</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">6</td>
                                                        <td style="text-align:justify">Dr. Kamlesh Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">7</td>
                                                        <td style="text-align:justify">Dr. Guniputi Balanarasimha</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">8</td>
                                                        <td style="text-align:justify">Dr. Trinadh Jadam</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">9</td>
                                                        <td style="text-align:justify">Dr. Rupshree Ozah</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">10</td>
                                                        <td style="text-align:justify">Dr. Thota S S Bhaskara Rao</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">11</td>
                                                        <td style="text-align:justify">Dr. G. Veeresalingam</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">12</td>
                                                        <td style="text-align:justify">Dr. Jagesh Kumar Prusty</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">13</td>
                                                        <td style="text-align:justify">Dr. Gejendhiran. S</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">14</td>
                                                        <td style="text-align:justify">Dr. Manish Sharma</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mechanical Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">15</td>
                                                        <td style="text-align:justify">Dr. A. V. Pavan Kumar</td>
                                                        <td style="text-align:justify">Professor & Head</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">16</td>
                                                        <td style="text-align:justify">Dr. Somu Vijaya Bhaskar</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">17</td>
                                                        <td style="text-align:justify">Dr. Vineet Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">18</td>
                                                        <td style="text-align:justify">Dr. Satish Kumar Ramoji</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">19</td>
                                                        <td style="text-align:justify">Dr. R. Saravana Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">20</td>
                                                        <td style="text-align:justify">Dr. Sovit Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">21</td>
                                                        <td style="text-align:justify">Mr. Ch Srinivas</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electrical & Electronics Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">22</td>
                                                        <td style="text-align:justify">Dr. K. Sathesh</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electronics and Communication Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">23</td>
                                                        <td style="text-align:justify">Dr. V. Saikumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electronics and Communication Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">24</td>
                                                        <td style="text-align:justify">Dr. Grande Naga Jyothi</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Electronics and Communication Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">25</td>
                                                        <td style="text-align:justify">Dr. Vivek Jain</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electronics and Communication Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">26</td>
                                                        <td style="text-align:justify">Dr. G. Reddy Hemantha</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Electronics and Communication Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">27</td>
                                                        <td style="text-align:justify">Dr. R. Nidhya</td>
                                                        <td style="text-align:justify">Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">28</td>
                                                        <td style="text-align:justify">Dr. D. J. Ashpin Pabi</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">29</td>
                                                        <td style="text-align:justify">Dr. Gayathri E</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">30</td>
                                                        <td style="text-align:justify">Dr. Senthil Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">31</td>
                                                        <td style="text-align:justify">Dr. K. Sree Divya</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">32</td>
                                                        <td style="text-align:justify">Dr. Kuraku Nirmala</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">33</td>
                                                        <td style="text-align:justify">Mr. A. Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">34</td>
                                                        <td style="text-align:justify">Dr. Koppisetti Giridhar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Technology</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">35</td>
                                                        <td style="text-align:justify">Mr. N. Saikiran</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Technology</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">36</td>
                                                        <td style="text-align:justify">Dr. G. Jenifa</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (Artificial
                                                                Intelligence)</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">37</td>
                                                        <td style="text-align:justify">Mr. S. Thanga Prasath</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (Artificial
                                                                Intelligence)</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">38</td>
                                                        <td style="text-align:justify">Mr. Yawar Ayub Matta</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (Data Science)
                                                        </td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">39</td>
                                                        <td style="text-align:justify">Dr. M. Kiran Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (Data Science)
                                                        </td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">40</td>
                                                        <td style="text-align:justify">Dr. Chandra Prakash Gupta</td>
                                                        <td style="text-align:justify">Professor & Dean - School of Computing</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (Cyber Security)
                                                        </td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">41</td>
                                                        <td style="text-align:justify">Mr. Goli Nageswararao</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (Cyber Security)
                                                        </td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">42</td>
                                                        <td style="text-align:justify">Dr. S. Priya</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (AI & ML)</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">43</td>
                                                        <td style="text-align:justify">Dr. E. Sandhya</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Science & Engineering (AI & ML)</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">44</td>
                                                        <td style="text-align:justify">Dr. Bhanu Sree Reddy</td>
                                                        <td style="text-align:justify">Professor & Dean of Management Studies</td>
                                                        <td style="text-align:justify">Management Studies</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">45</td>
                                                        <td style="text-align:justify">Dr. D. Pradeep Kumar</td>
                                                        <td style="text-align:justify">Professor & Registrar</td>
                                                        <td style="text-align:justify">Management Studies</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">46</td>
                                                        <td style="text-align:justify">Dr. V V Subba Rao Adhikari</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Management Studies</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">47</td>
                                                        <td style="text-align:justify">Dr. Prem Sundar. M</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Management Studies</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">48</td>
                                                        <td style="text-align:justify">Dr. G. Thouseef Ahamed</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Management Studies</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">49</td>
                                                        <td style="text-align:justify">Mr. V. Venkata Rao</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Management Studies</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">50</td>
                                                        <td style="text-align:justify">Dr. N. Naveen Kumar</td>
                                                        <td style="text-align:justify">Professor & Head</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">51</td>
                                                        <td style="text-align:justify">Dr. Sivaraj C</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">52</td>
                                                        <td style="text-align:justify">Dr. R. Maruthamuthu</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">53</td>
                                                        <td style="text-align:justify">Dr. J. Jude Moses Anto Devakanth</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">54</td>
                                                        <td style="text-align:justify">Dr. Srinivasan Jagannathan</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">55</td>
                                                        <td style="text-align:justify">Mr. P. Seshu Kumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">56</td>
                                                        <td style="text-align:justify">Mrs. Roopa Prasad</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Computer Applications</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">57</td>
                                                        <td style="text-align:justify">Dr. Aju Aravind</td>
                                                        <td style="text-align:justify">Associate Professor & Head</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">58</td>
                                                        <td style="text-align:justify">Dr. Sudhakar Beedam</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">59</td>
                                                        <td style="text-align:justify">Dr. Shanmuga Priya</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">60</td>
                                                        <td style="text-align:justify">Dr. Bishnu Paramguru Mahapatra</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">61</td>
                                                        <td style="text-align:justify">Dr. Anitha Sr.</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">62</td>
                                                        <td style="text-align:justify">Dr. G. Hemalatha</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">63</td>
                                                        <td style="text-align:justify">Dr. S. Mohankumar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">64</td>
                                                        <td style="text-align:justify">Dr. R. Sriganesh</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">English & Foreign Languages</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">65</td>
                                                        <td style="text-align:justify">Dr. R. Saravana</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">66</td>
                                                        <td style="text-align:justify">Dr. A. Subba Rao</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">67</td>
                                                        <td style="text-align:justify">Dr. Ramasamy Subramaniam</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">68</td>
                                                        <td style="text-align:justify">Dr. Bibin Mathew</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">69</td>
                                                        <td style="text-align:justify">Dr. Ramesh P</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">70</td>
                                                        <td style="text-align:justify">Dr. Bhanupriya C. K</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">71</td>
                                                        <td style="text-align:justify">Dr. Sangeetha Dhawan</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Mathematics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">72</td>
                                                        <td style="text-align:justify">Dr. M. Chandra Sekhar</td>
                                                        <td style="text-align:justify">Associate Professor & Head</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">73</td>
                                                        <td style="text-align:justify">Dr. N. Nanda Kumar Reddy</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">74</td>
                                                        <td style="text-align:justify">Dr. N. Reddeppa</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">75</td>
                                                        <td style="text-align:justify">Dr. Jagadeesh Babu Bellam</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">76</td>
                                                        <td style="text-align:justify">Dr. Sunku Sreedhar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">77</td>
                                                        <td style="text-align:justify">Dr. Rajesh Dagupati</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">78</td>
                                                        <td style="text-align:justify">Dr. K. Chandrakanta</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">79</td>
                                                        <td style="text-align:justify">Dr. Agnibha Das Majumdar</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">80</td>
                                                        <td style="text-align:justify">Dr. Charan Kuchi</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Physics</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">81</td>
                                                        <td style="text-align:justify">Dr. K. Chandra Mohan</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">82</td>
                                                        <td style="text-align:justify">Dr. Gajanan Kunde</td>
                                                        <td style="text-align:justify">Associate Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">83</td>
                                                        <td style="text-align:justify">Dr. P. Amaladass</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">84</td>
                                                        <td style="text-align:justify">Dr. Renjith Bhaskaran</td>
                                                        <td style="text-align:justify">Assistant Professor & Head</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">85</td>
                                                        <td style="text-align:justify">Dr. M. Balaji</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">86</td>
                                                        <td style="text-align:justify">Dr. Abhijit Bijanu</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">87</td>
                                                        <td style="text-align:justify">Dr. Sanoop P</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">88</td>
                                                        <td style="text-align:justify">Dr. Ugrabadi Sahoo</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align:justify">89</td>
                                                        <td style="text-align:justify">Dr. C. V. Raju</td>
                                                        <td style="text-align:justify">Assistant Professor</td>
                                                        <td style="text-align:justify">Chemistry</td>
                                                        <td><a href="#" target="_blank">View Profile</a></td>
                                                </tr>

                                        </tbody>
                                </table>
                        </div>
                </div> -->


        <div class="ex-center">

                <div class="container">

                        <!-- <div class="submenu border-bottom pb-3" id="library-tabs">

                                                                                        <ul class="d-flex flex-start">

                                                                                                <li><a href="#tab-1" class="active" data-tab="tab-1">Civil Engineering</a></li>
                                                                                                <li><a href="#tab-9" class="" data-tab="tab-9">Mechanical Engineering</a> </li>
                                                                                                <li><a href="#tab-8" class="" data-tab="tab-8">Electrical & Electronics Engineering</a>
                                                                                                </li>
                                                                                                <li><a href="#tab-7" class="" data-tab="tab-7">Electronics & Communication Engineering
                                                                                                        </a> </li>
                                                                                                <li><a href="#tab-2" class="" data-tab="tab-2">Computer Science & Engineering </a> </li>
                                                                                                <li><a href="#tab-16" class="" data-tab="tab-16">Compter Science & Technology </a> </li>
                                                                                                <li><a href="#tab-3" class="" data-tab="tab-3">Computer Science & Engineering -
                                                                                                                Artificial Intelligence </a> </li>
                                                                                                <li><a href="#tab-4" class="" data-tab="tab-4">Computer Science & Engineering -
                                                                                                                Artificial Intelligence and Machine Learning </a> </li>
                                                                                                <li><a href="#tab-5" class="" data-tab="tab-5">Computer Science & Engineering - Data
                                                                                                                Science </a> </li>
                                                                                                <li><a href="#tab-6" class="" data-tab="tab-6">Computer Science & Engineering - Cyber
                                                                                                                Security </a> </li>


                                                                                                <li><a href="#tab-efl" class="" data-tab="tab-efl">English & Foreign Languages </a></li>
                                                                                                <li><a href="#tab-maths" class="" data-tab="tab-maths">Mathematics </a> </li>
                                                                                                <li><a href="#tab-physics" class="" data-tab="tab-physics">Physics </a> </li>
                                                                                                <li><a href="#tab-chemistry" class="" data-tab="tab-chemistry">Chemistry </a>
                                                                                                <li><a href="#tab-10" class="" data-tab="tab-10">Management Studies </a> </li>
                                                                                                <li><a href="#tab-11" class="" data-tab="tab-11">Computer Applications </a> </li>
                                                                                                </li>


                                                                                        </ul>

                                                                                </div> -->

                </div>

        </div>



        <div class="cse-section tabs-content faculty-sec department-faculty" id="tab-1">
                <div class="container">
                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Civil Engineering</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Dr Dipankar Roy.jpeg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Dipankar Roy</h3>
                                                        <p> Professor &amp; Dean - School of Engineering <br>
                                                                Ph.D. (University of Pisa, Italy)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/1" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/vishal.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Vishal Singh Rawat</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Tokyo Metropolitan University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/698" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/nunnapriya.png"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Nunna Tagore Sai Priya</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (IIT, Kharagpur)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/677" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>


                                </ul>
                        </div>


                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Science & Engineering</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">


                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7256.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. R. Nidhya</h3>
                                                        <p> Professor <br>
                                                                Ph.D. (Anna University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/83" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7265.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. D. J. Ashpin Pabi</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (Annamalai University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/90" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7933.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. K. Sree Divya</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (SPMVV, Tirupati)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/146" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7299.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Kuraku Nirmala</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Puducherry Technological University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/635" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7296.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Erapaneni Gayatri</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (VIT, Vellore)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/632" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/senthil(1).jpg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Senthil Kumar. K</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Anna University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/679" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7323.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. A. Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                M.Tech.</p>
                                                        <a href="https://mits.ac.in/facultyprofile/456" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>



                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Science & Engineering - Artificial Intelligence</span>
                                </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Jenifa.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. G. Jenifa</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Anna University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/551" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/thanga.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. S. Thanga Prasath</h3>
                                                        <p> Asst. Professor <br>
                                                                M.Tech., (Ph.D.) (VIT, Vellore)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/725" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                </ul>
                        </div>



                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Science and Engineering - Artificial Intelligence and
                                                Machine Learning</span></div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/f7c67a4d94650daa5db6b47ace152032.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. S. Priya</h3>
                                                        <p> Sr. Asst. Professor <br>
                                                                Ph.D. (Anna University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/692" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Sandhya.jpeg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sandhya. E</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (SRMIST, Chennai)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/501" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>



                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Science and Engineering - Data Science</span></div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/kiran.jfif" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. M. Kiran Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (VIT University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/408" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Yawar Ayub Matta.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. Yawar Ayub Matta</h3>
                                                        <p> Asst. Professor <br>
                                                                M.Tech.</p>
                                                        <a href="https://mits.ac.in/facultyprofile/664" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>



                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Science & Engineering - Cyber Security</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/gupta.png" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Chandra Prakash Gupta</h3>
                                                        <p> Professor &amp; Dean-School of Computing <br>
                                                                Ph.D. (University of Kota)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/730" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/goli.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. Goli Nageswararao</h3>
                                                        <p> Asst. Professor <br>
                                                                M.Tech., (Ph.D.) (IIT, Tirupati)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/719" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>






                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Science & Technology </span></div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7896.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Koppisetti Giridhar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Annamalai University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/160" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7909.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. N. Saikiran</h3>
                                                        <p> Asst. Professor <br>
                                                                M.Tech., (Ph.D) (Saveetha university)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/448" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>


                                </ul>
                        </div>




                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Electronics and Communication
                                                Engineering</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="public/uploads/faculty/d2d05aafc81b3f86d9a6aef10752f751.jpeg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. K. Sathesh</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (Anna University)</p>
                                                        <a href="facultyprofile/177" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="public/uploads/faculty/Naga Jyothi.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Grande Naga Jyothi</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (VIT University)</p>
                                                        <a href="facultyprofile/400" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="public/uploads/faculty/vivek.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Vivek Jain</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Devi Ahilya Vishwavidyalay, Govt. University)</p>
                                                        <a href="facultyprofile/437" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="public/uploads/faculty/3ccc236dd951753b0d97d3a15774c510.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. G. Reddy Hemantha</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (JNTUA, Anantapuramum)</p>
                                                        <a href="facultyprofile/396" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="public/uploads/faculty/sai.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. V. Sai Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Rayalaseema University)</p>
                                                        <a href="facultyprofile/201" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>


                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Electrical & Electronics Engineering</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Pavan Kumar.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. A. V. Pavan Kumar</h3>
                                                        <p> Professor &amp; Head <br>
                                                                Ph.D. (BITS-Pilani, Hyderabad)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/224" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/somu.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Somu Vijaya Bhaskar</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (University of Florida )</p>
                                                        <a href="https://mits.ac.in/facultyprofile/694" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Vineet Kumar.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Vineet Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D., (NIT, Hamirpur)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/597" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/satish.jfif" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Satish Kumar Ramoji</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT Silchar)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/625" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Saravana Kumar.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. R. Saravana Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Puducherry)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/583" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/4c433f2c7aa366903feaf92246f87d1a.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sovit Kumar Pradhan</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Silchar)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/703" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Ch Srinivas.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. Ch Srinivas</h3>
                                                        <p> Asst. Professor <br>
                                                                M.Tech., (Ph.D.) (Christ University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/480" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>



                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Mechanical Engineering</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/principal.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. C. Yuvaraj</h3>
                                                        <p> Professor &amp; Vice Chancellor (I/c) <br>
                                                                Ph.D. (Bangalore University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/245" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/1743130408070.jpg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. P. Sivaiah</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (NIT, Karnataka)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/308" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/PHOTO_ Dr. Kamlesh Kumar(1).png"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Kamlesh Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Rourkela)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/311" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/bala.png" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Guniputi Balanarasimha</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Karnataka)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/702" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/3c1c3241831b334db972daa4ffa6a6a2.jpg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Manish Sharma</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (SVNIT, Surat)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/318" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/thrinadh.jpeg"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Thrinadh Jadam</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Rourkela)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/707" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Rupshree Ozah.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Rupshree Ozah</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NERIST, Nirjuli)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/338" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/thota.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Thota S S Bhaskara Rao</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Rourkela)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/596" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Veeresalingam.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. G. Veeresalingam</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Rourkela)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/613" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Jagesh Kumar Prusty.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Jagesh Kumar Prusty</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Rourkela)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/610" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Gejendhiran.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Gejendhiran. S</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Puducherry)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/619" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                </ul>
                        </div>




                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>English & Foreign Languages</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Aju Aravind.png" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Aju Aravind</h3>
                                                        <p> Assoc. Professor & Head<br>
                                                                Ph.D. (Mahatma Gandhi University)</p>
                                                        <a href="../facultyprofile/683.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/sudhakar.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sudhakar Beedam</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (EFLU)</p>
                                                        <a href="../facultyprofile/691.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/DSC_7358.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. S. Shanmuga Priya</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (SPMVV, Women&#039;s University)</p>
                                                        <a href="../facultyprofile/281.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/bishnu.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Bishnu Paramguru Mahapatra</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (Berhampur University)</p>
                                                        <a href="../facultyprofile/697.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/anitha.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. B. Anitha</h3>
                                                        <p> Sr. Asst. Professor <br>
                                                                Ph.D. (S V University, Tirupati)</p>
                                                        <a href="../facultyprofile/413.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/DSC_7346.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. G. Hemalatha</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Bharathiyar University)</p>
                                                        <a href="../facultyprofile/552.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Dr.Mohankumar S_English.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. S. Mohankumar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (VIT University)</p>
                                                        <a href="../facultyprofile/330.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/DSC_7349.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. R. Sriganesh</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Tiruchirappalli)</p>
                                                        <a href="../facultyprofile/332.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>


                                </ul>
                        </div>


                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Mathematics</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Dr.%20R.%20Saravana.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. R. Saravana</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (S V University, Tirupati)</p>
                                                        <a href="../facultyprofile/351.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Dr. A. Subba Rao.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. A. Subba Rao</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (S V University, Tirupati)</p>
                                                        <a href="../facultyprofile/353.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/DSC_7463.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Ramasamy Subramaniam</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Gandhigram Rural Institute, Dindigul)</p>
                                                        <a href="../facultyprofile/355.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/bibin.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Bibin Mathew</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Calicut)</p>
                                                        <a href="../facultyprofile/696.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/DSC_7448.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Ramesh . P</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Periyar University)</p>
                                                        <a href="../facultyprofile/526.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/priya.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Bhanupriya C. K </h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Calicut)</p>
                                                        <a href="../facultyprofile/681.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/sangeetha.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sangeeta Dhawan </h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (BITS-Pilani, Hyderabad)</p>
                                                        <a href="../facultyprofile/693.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>


                                </ul>
                        </div>


                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Physics</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Chandra Sekhar.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. M. Chandra Sekhar</h3>
                                                        <p> Assoc. Professor &amp; Head <br>
                                                                Ph.D. (S V University, Tirupati)</p>
                                                        <a href="../facultyprofile/372.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Dr. N. Nanda Kumar Reddy.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. N. Nanda Kumar Reddy</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (S V University, Tirupati)</p>
                                                        <a href="../facultyprofile/378.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/redde.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. N. Reddeppa</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (S. V. University)</p>
                                                        <a href="../facultyprofile/370.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Dr. Jagadeesh Babu Bellam.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Jagadeesh Babu Bellam</h3>
                                                        <p> Asst. Professor <br>
                                                                D.Sc. (CINVESTAV-IPN, Mexico)</p>
                                                        <a href="../facultyprofile/375.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>


                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Sunku Sreedhar.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sunku Sreedhar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (University of Hyderabad)</p>
                                                        <a href="../facultyprofile/379.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Rajesh Dagupati.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Rajesh Dagupati</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Sri Venkateswara University)</p>
                                                        <a href="../facultyprofile/550.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Charan Kuchi.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Charan Kuchi</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (S V University, Tirupati)</p>
                                                        <a href="../facultyprofile/482.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Chandrakanta.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. K. Chandrakanta</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT-Rourkela)</p>
                                                        <a href="../facultyprofile/387.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Agnibha Das Majumdar.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Agnibha Das Majumdar</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Lovely Professional University)</p>
                                                        <a href="../facultyprofile/503.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>


                                </ul>
                        </div>

                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Chemistry</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Chandra Mohan.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. K. Chandra Mohan</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (S V University, Tirupathi)</p>
                                                        <a href="../facultyprofile/376.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/kunde.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Gajanan Kunde</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (ICT (formerly UDCT))</p>
                                                        <a href="../facultyprofile/710.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Amaladass.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. P. Amaladass</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Madras University)</p>
                                                        <a href="../facultyprofile/368.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Renjith Bhaskaran.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Renjith Bhaskaran</h3>
                                                        <p> Asst. Professor &amp; Head <br>
                                                                Ph.D. (IIT, Guwahati)</p>
                                                        <a href="../facultyprofile/377.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/1c33f336b2573fe1357aa193e4999386.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. M. Balaji</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Pusan National University, South Korea)</p>
                                                        <a href="../facultyprofile/595.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/raju.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. C. Venkateswara Raju</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (CSIR-CECRI)</p>
                                                        <a href="../facultyprofile/602.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Abhijit Bijanu.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Abhijit Bijanu</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (AcSIR)</p>
                                                        <a href="../facultyprofile/631.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Sanoop P.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sanoop P</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (University of Kerala)</p>
                                                        <a href="../facultyprofile/500.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="../public/uploads/faculty/Ugrabadi Sahoo.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Ugrabadi Sahoo</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT, Rourkela)</p>
                                                        <a href="../facultyprofile/620.html" target="_blank">View Profile</a>
                                                </div>
                                        </li>

                                </ul>
                        </div>


                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Management Studies</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">


                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/bhanu.png" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Bhanu Sree Reddy</h3>
                                                        <p> Professor &amp; Dean-School of Management <br>
                                                                Ph.D. (Sri Venkateswara University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/701" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/pradeep.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. D. Pradeep Kumar</h3>
                                                        <p> Professor &amp; Registrar (I/c) <br>
                                                                Ph.D. (S K University, Ananthapur)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/270" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7021.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. G. Thouseef Ahamed</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Sri Krishnadevaraya University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/640" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/subba.jpg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. V V Subba Rao Adhikari</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Tata Institute of Social Sciences )</p>
                                                        <a href="https://mits.ac.in/facultyprofile/718" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/prem.jfif" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Prem Sundar. M</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (NIT - Tiruchirappalli)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/726" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/DSC_7012.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. V. Venkata Rao</h3>
                                                        <p> Asst. Professor <br>
                                                                M.B.A., M.Phil.</p>
                                                        <a href="https://mits.ac.in/facultyprofile/292" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                </ul>
                        </div>


                        <div class="d-flex flex-wrap justify-content-start fac-dec">
                                <div class="heading"><span>Computer Applications</span> </div>

                        </div>


                        <div class="fac-content-dec">

                                <ul class="d-flex flex-wrap justify-content-start">

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Naveen Kumar.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. N. Naveen Kumar</h3>
                                                        <p> Professor &amp; Head <br>
                                                                Ph.D. (S V University, Tirupathi)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/254" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>


                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Sivaraj.JPG" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Sivaraj C</h3>
                                                        <p> Assoc. Professor <br>
                                                                Ph.D. (NIT, Tiruchirappalli)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/259" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Maruthamuthu.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. R. Maruthamuthu</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Anna University, Chennai)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/260" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Srinivasan Jagannathan.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. Srinivasan Jagannathan</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Bharathiar University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/263" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/jude.jpeg" alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Dr. J. Jude Moses Anto Devakanth</h3>
                                                        <p> Asst. Professor <br>
                                                                Ph.D. (Manonmaniam Sundaranar University)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/634" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Seshu Kumar.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mr. P. Seshu Kumar</h3>
                                                        <p> Asst. Professor <br>
                                                                M.C.A., M.Tech., (Ph.D) (JNTU Kakinada)</p>
                                                        <a href="https://mits.ac.in/facultyprofile/473" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>

                                        <li>
                                                <div class="place-icon">
                                                        <img src="https://mits.ac.in/public/uploads/faculty/Roopa Prasad.JPG"
                                                                alt="">
                                                </div>
                                                <div class="fac-dec">
                                                        <h3>Mrs. Roopa Prasad</h3>
                                                        <p> Asst. Professor <br>
                                                                M.C.A., M.Tech.</p>
                                                        <a href="https://mits.ac.in/facultyprofile/506" target="_blank">View
                                                                Profile</a>
                                                </div>
                                        </li>
                                </ul>
                        </div>


                </div>
        </div>
@endsection