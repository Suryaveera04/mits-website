@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>National Cadet Corps (Air Wing)</h1>
    </div>
    <div class="ex-center ncc-tab pt-4">
        <div class="container">
            <div class="border-bottom pb-3">
                <ul class="d-flex flex-start blue-btn" id="sub-tabs">
                    <li>
                        <a href="#tab-1" data-tab="tab-1" class="active">Home</a>
                    </li>
                    <li>
                        <a href="#tab-33" data-tab="tab-33" class="">About NCC</a>
                    </li>

                    <li>
                        <a href="#tab-2" data-tab="tab-2" class="">Activities & Training</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/assoc/Selected%20NCC%20cadets%202025-2026.pdf"
                            target="_blank">Selected NCC cadets 2025-2026</a>
                    </li>
                    <li>
                        <a href="#tab-3" data-tab="tab-3" class="">Uniform</a>
                    </li>
                    <li>
                        <a href="#tab-4" data-tab="tab-4" class="">Events</a>
                    </li>
                    <li>
                        <a href="#tab-5" data-tab="tab-5" class="">Downloads</a>
                    </li>
                    <li>
                        <a href="#tab-6" data-tab="tab-6">How to Join</a>
                    </li>
                    <li>
                        <a href="#tab-6" data-tab="tab-7">Gallery</a>
                    </li>

                </ul>
            </div>
        </div>
    </div>

    <div class="cell-section sub-tab-content active" id="tab-1">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <!-- <div class="ncc-img" style="text-align:center;">
                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/assets/images/MITS NCC1.jpg" alt="MITS NCC"
                                                                                                                                                                                                                                                                        style="height:400px; width:800px; display:inline-block; object-fit:cover;">
                                                                                                                                                                                                                                                                </div> -->
            <div class="owl-carousel owl-theme ncc-slide">

                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/assets/images/MITS NCC-AC.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/assets/images/MITS-NCC-AW-1.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/assets/images/MITS-NCC-AW-2.jpeg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/assets/images/12MITS-NCC-AW-3.jpeg">
                    </div>
                </div>

            </div>
            <!--slide end-->

            <div class="subheading">Misson</div>
            <div class="text-align:justify">The mission of the NCC Air Wing at MITS is to build character, leadership
                qualities, and
                civic responsibility in students. Through structured aviation-oriented training and social service
                activities, the unit nurtures confident and service-oriented youth.</div>

            <div class="subheading">Brief History </div>
            <div class="text-align:justify">The NCC Air Wing at MITS began its journey in the academic year 2025 - 2026
                with the
                sanctioning of 16 cadets by 11 (A) AIR SQN (T) NCC, Tirupati, marking a significant milestone in the
                institute’s commitment to youth leadership and national service. With the introduction of this unit,
                students gained access to Air Wing training, aero-modelling activities, and national-level NCC
                opportunities. The NCC Air Wing Cell continues to grow as a platform for discipline, leadership, and
                patriotic service among the youth of MITS.</div>
            <br><br><br>

            <div class="nss-content-ncc">
                <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                    <h3>Dr. Charan Kuchi</h3>
                    <h4>Caretaker Officer (CTO), <br>Assistant Professor,
                        <br>Department of Physics,
                        <br>MITS Deemed to be University,
                        <br>Madanapalle – 517326
                        <br>Mobile: +91 9705559770
                        <br>Email: nccairwing@mits.ac.in
                    </h4>


                </div>
            </div>




        </div>
    </div>


    <!---tab --->


    <div class="cell-section sub-tab-content pt-0" id="tab-33">
        <div class="container">
            <!--slide start-->
            <h3>About NCC</h3>

            <div class="text">National Cadet Corps is a Tri-Services Organisation comprising the Army, Navy and Air Force,
                engaged in grooming the youth – 'The Leaders of Tomorrow' – into disciplined and patriotic citizens. After
                independence, the present-day NCC under the Ministry of Defence came into existence on 16 Apr 1948 through
                the NCC Act XXXI, 1948. NCC was formally inaugurated on 15 Jul 1948, as soon as the schools and colleges
                reopened after summer vacation. The Girls Division of the NCC was started in Jul 1949. In 1950, Air Wing was
                added on 01 Apr with one Air squadron each at Bombay and Kolkata. The Naval Wing of the NCC was raised in
                Jul 1952, thus completing the true representation of all services in the Corps. Presently, NCC has
                approximately 13 Lakhs Cadets under its fold.</div>

            <h3>MOTTO</h3>

            <div class="text">Unity and Discipline</div>

            <h3>PLEDGE</h3>
            <p>WE THE CADETS OF THE NATIONAL CADET CORPS,<br />
                <br />
                DO SOLOEMNLY PLEDGE THAT WE SHALL ALWAYS UPHOLD THE UNITY OF INDIA.<br />
                <br />
                WE RESOLVE TO BE DISCIPLINED AND RESPONSIBLE CITIZEN OF OUR NATION.<br />
                <br />
                WE SHALL UNDERTAKE POSITIVE COMMUNITY SERVICE IN THE SPIRIT OF SELFLESSNESS
                AND CONCERN FOR OUR FELLOW BEINGS.
            </p>
            <h3>NCC FLAG</h3>


            <!--slide end-->

            <div class="ncc-img">
                <img src="https://mits.ac.in/assets/images/ncc-flag.jpg" width="500">
            </div>

            <div class="heading mb-3">NCC Song</div>
            <div class="program-list">
                <p>Hum Sab Bharatiya Hain, Hum Sab Bharatiya Hain<br />
                    <br />
                    Apni Manzil Ek Hai, Ha Ha Ha Ek Hai, Ho Ho Ho Ek Hai,<br />
                    <br />
                    Hum Sab Bharatiya Hain<br />
                    <br />
                    Kashmir Ki Dharti Rani Hai, Sartaj Himalaya Hai<br />
                    <br />
                    Sadiyon Se Hamne Isko Apne Khoon Se Pala Hai<br />
                    <br />
                    Desh Ki Raksha Ki Khatir Hum Shamshir Utha Lenge<br />
                    <br />
                    Hum Shamshir Utha Lenge<br />
                    <br />
                    Bikhre Bikhre Tare Hain Hum Lekin Jhilmil Ek Hai<br />
                    <br />
                    Ha Ha Ha Ha Ek Hai, Hum Sab Bharatiya Hain<br />
                    <br />
                    Mandir Gurudware Bhi Hain Yahan, Aur Masjid Bhi Hai Yahan<br />
                    <br />
                    Girija Ka Ghadiyal Kahin , Mulla Ki Kahin Hai Azan<br />
                    <br />
                    Ek Hi Apna Ram Hai , Ek Hi Allah-Tala Hai<br />
                    <br />
                    Ek Hi Allah-Tala Hai<br />
                    <br />
                    Rang&ndash;Birange Deepak Hain, Lekin Mahfil Ek Hai<br />
                    <br />
                    Ha Ha Ha Ek Hai, Ho Ho Ho Ek HaiHum<br />
                    <br />
                    Sab Bharatiya Hain, Hum Sab Bharatiya Hain !!
                </p>
            </div>
        </div>
    </div>


    <div class="gallery-section sub-tab-content" id="tab-2">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="">
                <div class="">


                    <!-- <div class="program-list">
                                                                                                                                                                                                                                                                                                                                                    <ul>
                                                                                                                                                                                                                                                                                                                                                        <li style="text-align:justify"><a
                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/assoc/Selected NCC cadets 2025-2026.pdf"
                                                                                                                                                                                                                                                                                                                                                                target="_blank">Selected NCC cadets 2025-2026</a>
                                                                                                                                                                                                                                                                                                                                                        </li>
                                                                                                                                                                                                                                                                                                                                                    </ul>
                                                                                                                                                                                                                                                                                                                                                </div> -->
                    <h3>Activities & Training</h3>

                    <div class="text">The NCC Air Wing at MITS conducts a broad range of military, aviation, and
                        personality-development activities under the guidance of trained instructors and the affiliated
                        squadron.</div>

                    <h3>Regular Activities</h3>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Parade drills (fall-in, fall-out, march-past, commands)</li>
                            <li style="text-align:justify">Physical training (PT), endurance exercises, and games</li>
                            <li style="text-align:justify">Weapon training (as permitted by the unit)</li>
                            <li style="text-align:justify">Aeromodelling basics and demonstrations</li>
                            <li style="text-align:justify">Theory classes on civil aviation, meteorology, and flight
                                principles</li>

                        </ul>
                    </div>

                    <h3>Special Training</h3>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Annual Training Camps (ATC)</li>
                            <li style="text-align:justify">Combined Annual Training Camps (CATC)</li>
                            <li style="text-align:justify">Inter-Group Competitions</li>
                            <li style="text-align:justify">Social service & community outreach (Swachh Bharat, voter
                                awareness, tree plantation)</li>
                            <li style="text-align:justify">Adventure activities: trekking, cycling, hiking</li>
                            <li style="text-align:justify">Leadership and personality development workshops</li>

                        </ul>
                    </div>

                    <h3>Highlights</h3>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Opportunities to attend prestigious camps such as Vayu Sainik
                                Camp (VSC), Republic day camp (RDC)</li>
                            <li style="text-align:justify">Exposure to aviation-related subjects and practical sessions</li>
                            <li style="text-align:justify">Participation in college events, Republic Day, Independence Day
                                parades</li>
                            <li style="text-align:justify">Interaction with Air Force officers during squadron training days
                            </li>

                        </ul>
                    </div>



                </div>
            </div>
        </div>
    </div>

    <div class="gallery-section sub-tab-content" id="tab-3">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="">
                <div class="">
                    <h3>Uniform</h3>


                    <div class="text">The NCC Air Wing cadets at MITS are provided with a complete uniform and accessories
                        by the institute, ensuring that all students participate with pride and uniformity.</div>

                    <h3>Uniform Components</h3>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Blue shirt and trousers</li>
                            <li style="text-align:justify">Beret with NCC badge and Hackle </li>
                            <li style="text-align:justify">Belt with brass buckle and Leather belt</li>
                            <li style="text-align:justify">Lanyard</li>
                            <li style="text-align:justify">Parade shoes</li>
                            <li style="text-align:justify">Name plate</li>
                            <li style="text-align:justify">Ranks (issued as per promotions)</li>

                        </ul>
                    </div>

                    <h3>Uniform Guidelines</h3>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Cadets must maintain uniform neatness and proper fitting.</li>
                            <li style="text-align:justify">Uniform must be worn during parades, training sessions, camps,
                                and official NCC events. </li>
                            <li style="text-align:justify">Accessories such as badges, ranks, and lanyards must be worn only
                                as per NCC standards.</li>


                        </ul>
                    </div>
                    <div class="ncc-img">
                        <img src="https://mits.ac.in/assets/images/Uniform.png" width="500">
                    </div><br><br>
                    <h3>Ranks</h3>
                    <div class="ncc-img">
                        <img src="https://mits.ac.in/assets/images/Ranks.jpg" width="500">
                    </div>



                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="gallery-section sub-tab-content" id="tab-4">
        <div class="container">

            <div class="program-list">
                <ul>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/Visit of the Commanding Officer for NCC Air Wing Cadet Selections.pdf"
                            target="_blank">A Visit of the Commanding Officer for NCC Air Wing Cadet Selections was
                            organized by NCC Air Wing, MITS on 21st October 2026.
                        </a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/RC Aircraft Aeromodelling Training and IGC-1 (AIVSC-2026) Selection Activities.pdf"
                            target="_blank">Participation in "RC Aircraft Aeromodelling Training and IGC-1 (AIVSC-2026)
                            Selection Activities" at RC Build Fly Club, Chennai from 01st to 03rd August 2026.
                        </a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/7. CATC- III Camp and NCC Air Wing Activities.pdf"
                            target="_blank">Participation in CATC-III Camp and NCC Air Wing Activities at SVCE, Tirupathi
                            from 16th to 18th June 2026.
                        </a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/6. World No Tobacco Day Awareness Campaign.pdf"
                            target="_blank">An Awareness Campaign on "World No Tobacco Day" was organized by NCC Air Wing
                            on 31st May 2026.</a>
                    </li>

                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/5. Visit of Commanding Officer, 11(A) Air SQN (T) NCC.pdf"
                            target="_blank">Visit of Commanding Officer, 11(A) Air SQN (T) NCC was organized by NCC Air Wing
                            on 22nd May 2026.
                        </a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/4. 0.22 Rifle-25 Meter Range Firing Practice.pdf"
                            target="_blank">0.22 Rifle-25 Meter Range Firing Practice was organized by NCC Air Wing on
                            16th March 2026.</a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/3. Two-Day Aeromodelling Design Workshop.pdf"
                            target="_blank">A Two-Day Aeromodelling Design Workshop was organized by NCC Air Wing on 23rd
                            & 24th February 2026.</a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/2. NCC Airwing _Trekking.pdf" target="_blank">NCC
                            Airwing Trekking Programme for Horsley Hills on 2nd February 2026</a>
                    </li>
                    <li style="text-align:justify"><a
                            href="https://mits.ac.in/assets/pdf/assoc/1. NCC Air Wing Uniform Distribution.pdf"
                            target="_blank">NCC Air Wing Uniform Distribution Programme at MITS on 22nd January 2026</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="gallery-section sub-tab-content" id="tab-5">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="ncc-details">
                <div class="ncc-tab-content">
                    <h3>Downloads</h3>
                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify"><a
                                    href="https://mits.ac.in/assets/pdf/assoc/162814116795NCC OE - 01 - Forms by Cdts - Acceptance of Enrolment.pdf"
                                    target="_blank">162814116795NCC OE - 01 - Forms by Cdts - Acceptance of Enrolment</a>
                            </li>
                            <li style="text-align:justify"><a
                                    href="https://mits.ac.in/assets/pdf/assoc/162814116813NCC OE - 02 - Forms by Cdts - Medical Certificate.pdf"
                                    target="_blank">162814116813NCC OE - 02 - Forms by Cdts - Medical Certificate</a>
                            </li>
                            <li style="text-align:justify"><a
                                    href="https://mits.ac.in/assets/pdf/assoc/162814116812NCC OE - 03 - Forms by Cdts - Extension of Enrolment.pdf"
                                    target="_blank">162814116812NCC OE - 03 - Forms by Cdts - Extension of Enrolment</a>
                            </li>
                            <li style="text-align:justify"><a
                                    href="https://mits.ac.in/assets/pdf/assoc/162814116813NCC OE - 04 - Forms by Cdts - Nomination to CWS.pdf"
                                    target="_blank">162814116813NCC OE - 04 - Forms by Cdts - Nomination to CWS</a>
                            </li>
                            <li style="text-align:justify"><a
                                    href="https://mits.ac.in/assets/pdf/assoc/Enrolment form 2024-25.pdf"
                                    target="_blank">Enrolment form 2024-25</a>
                            </li>
                            <li style="text-align:justify"><a
                                    href="https://mits.ac.in/assets/pdf/assoc/SD Enrolment Form.pdf" target="_blank">SD
                                    Enrolment Form</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="gallery-section sub-tab-content" id="tab-6">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="ncc-details">
                <div class="ncc-tab-content">
                    <h3>How to Join</h3>

                    <h4>Eligibility Criteria</h4>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Must be a bonafide student of MITS Deemed to be University.</li>
                            <li style="text-align:justify">Age limit: 16 to 26 years (as per NCC norms).</li>
                            <li style="text-align:justify">Should possess basic physical fitness and a willingness to
                                participate in drills, training, and camps.</li>
                            <li style="text-align:justify">Good academic standing and discipline record are preferred.</li>
                            <li style="text-align:justify">Both boys and girls are eligible.</li>


                        </ul>
                    </div>

                    <h4>How to Apply</h4>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">1. Download the NCC Air Wing Application Form from the institute
                                website or collect it from the NCC office.</li>
                            <li style="text-align:justify">2. Fill out the form and attach: <br>o Recent passport-size
                                photograph<br>o Copy of Student ID / Aadhaar<br>o Medical fitness certificate (if required)
                            </li>
                            <li style="text-align:justify">3. Submit the completed application to the NCC Air Wing Office
                                within the notified deadline.</li>
                            <li style="text-align:justify">4. Attend the physical fitness screening and brief interview
                                conducted by the NCC selection committee.</li>
                            <li style="text-align:justify">5. Selected candidates will receive an official confirmation and
                                must complete enrolment formalities.</li>


                        </ul>
                    </div>

                    <h4>Selection Process</h4>

                    <div class="program-list">
                        <ul>
                            <li style="text-align:justify">Initial document verification</li>
                            <li style="text-align:justify">Basic physical fitness test
                            </li>
                            <li style="text-align:justify">Short interview</li>
                            <li style="text-align:justify">Final approval by 11 (A) AIR SQN (T) NCC, Tirupati</li>

                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="gallery-section sub-tab-content" id="tab-7">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="heading text-center"> Gallery <span></span> </div>

            <div class="prospects flex mt-5">


                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-1.jpeg" alt="">

                </div>
                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-3.jpeg" alt="">

                </div>
                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-2.jpeg" alt="">

                </div>

                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-4.jpeg" alt="">

                </div>
                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-5.jpeg" alt="">

                </div>
                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-7.jpeg" alt="">

                </div>
                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-6.jpeg" alt="">

                </div>
                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-9.jpeg" alt="">

                </div>

                <div class="right">
                    <img src="https://mits.ac.in/public/uploads/iqac/NCC-AW-8.jpeg" alt="">

                </div>





            </div>

        </div>
    </div>

    <div class="gallery-section sub-tab-content" id="tab-8">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="ncc-details">
                <div class="ncc-tab-content">
                    <h3>MITS - National Cadet Corps Result Analysis</h3>
                    <div>
                        <div class="program-list">
                            <ul>
                                <li>All MITS-NCC C-Certificate cadets got eligibility for Indian Armed Forces under NCC
                                    special entry scheme job vacancies.</li>
                                <li>MITS -NCC got 100% result in C-Certificate examination for the academic year 2018-2019.
                                </li>
                                <li>MITS-NCC has achieved 100% result for the second consecutive year in B-Certificate
                                    examination.</li>
                            </ul>
                        </div>
                        <div class="subheading mb-3">National Cadet Corps &ndash; &lsquo;B &amp; C&rsquo; Certificate Result
                            Analysis</div>
                        <div class="faculty-table mb-4">
                            <table>
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Year</th>
                                        <th>Examination</th>
                                        <th>Appeared</th>
                                        <th>Passed</th>
                                        <th>Grade A</th>
                                        <th>Grade B</th>
                                        <th>Grade C</th>
                                        <th>Pass</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>2016-2019</td>
                                        <td>&lsquo;B-Certificate&rsquo;</td>
                                        <td>27</td>
                                        <td>27</td>
                                        <td>03</td>
                                        <td>19</td>
                                        <td>05</td>
                                        <td>100%</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>2016-2019</td>
                                        <td>&lsquo;C-Certificate&rsquo;</td>
                                        <td>26</td>
                                        <td>26</td>
                                        <td>01</td>
                                        <td>25</td>
                                        <td>00</td>
                                        <td>100%</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>2017-2020</td>
                                        <td>&lsquo;B-Certificate&rsquo;</td>
                                        <td>34</td>
                                        <td>34</td>
                                        <td>04</td>
                                        <td>27</td>
                                        <td>03</td>
                                        <td>100%</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>2017-2020</td>
                                        <td>&lsquo;C-Certificate&rsquo;</td>
                                        <td>26</td>
                                        <td>25</td>
                                        <td>01</td>
                                        <td>17</td>
                                        <td>07</td>
                                        <td>96.1%</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>2018-2021</td>
                                        <td>&lsquo;B-Certificate&rsquo;</td>
                                        <td>29</td>
                                        <td>28</td>
                                        <td>01</td>
                                        <td>26</td>
                                        <td>01</td>
                                        <td>96.1%</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td>2019-2022</td>
                                        <td>&lsquo;B-Certificate&rsquo;</td>
                                        <td>35</td>
                                        <td>35</td>
                                        <td>11</td>
                                        <td>24</td>
                                        <td>00</td>
                                        <td>100%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="gallery-section sub-tab-content" id="tab-9">
        <div class="container">
            <div class="rearch-flex">
                <div class="left">
                    <ul class="">
                        <li><a href="">NSS Year Plan 2021 <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="">NSS Year Plan 2020 <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="">NSS Year Plan 2019<i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">NSS Year Plan 2018 <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">NSS Year Plan 2017 <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">NSS Year Plan 2016<i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">NSS Faculty Committee <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="">NSS Student Committee<i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">Student Volunteers<i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">Gallery <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">Past Events <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href=" ">NCC<i class="fa-solid fa-arrow-right-long"></i></a></li>
                    </ul>
                </div>
                <div class="right">
                    <div class="research-box">
                        <div class="subheading">NSS</div>
                        <div class="text">Formed in 1965, the CSI has been instrumental in guiding the Indian IT industry
                            down the right path since its formative years.
                            Today, the CSI has 70 chapters all over India, 418 student branches, and more than 90000 members
                            including India's most famous IT industry leaders, brilliant scientists and dedicated
                            academicians</div>
                        <div class="ol-listing">
                            <div class="program-list">
                                <ul>
                                    <li>Orientation of NSS Volunteers : To get the NSS volunteers acquainted with the basics
                                        of NSS Programmes, 20 hours are allocated for their orientation through lectures,
                                        discussions, field visits, and audio-visualsOrientation of NSS Volunteers : To get
                                        the NSS volunteers acquainted with the basics of NSS Programmes, 20 hours are
                                        allocated for their orientation through lectures, discussions, field visits, and
                                        audio-visuals etc.</li>
                                    <li>Orientation of NSS Volunteers : To get the NSS volunteers acquainted with the basics
                                        of NSS Programmes, 20 hours are allocated for their orientation through lectures,
                                        discussions, field visits, and audio-visuals etc.</li>
                                    <li>Orientation of NSS Volunteers : To get the NSS volunteers acquainted with the basics
                                        of NSS Programmes, 20 hours are allocated for their orientation through lectures,
                                        discussions, field visits, and audio-visuals etc.</li>
                                    <li>Orientation of NSS Volunteers : To get the NSS volunteers acquainted with the basics
                                        of NSS Programmes, 20 hours are allocated for their orientation through lectures,
                                        discussions, field visits, and audio-visuals etc.</li>
                                    <li>Orientation of NSS Volunteers : To get the NSS volunteers acquainted with the basics
                                        of NSS Programmes, 20 hours are allocated for their orientation through lectures,
                                        discussions, field visits, and audio-visuals etc.</li>
                                </ul>
                            </div>
                        </div>
                        <h3>News & Events</h3>
                        <div class="publication-list">
                            <ul>
                                <li>
                                    <a href="" target="_blank">Faculty Publications 2017-2018</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="nss-content-ncc">
                        <h2 class="bg-red">Contact</h2>
                        <div class="boxr">
                            <h3>Lt. Dr. N. Naveen Kumar M</h3>
                            <h4>Associate NCC Officer</h4>
                            <p>Assistant Professor Department of ECE</p>
                            <ul>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p><span>E Mail :</span>ncc@mits.ac.in</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>



    <div class="gallery-section sub-tab-content" id="tab-10">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="ncc-details">
                <div class="ncc-tab-content">
                    <h3>NATIONAL CADET CORPS: 2018-19</h3>
                    <div class="faculty-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Cadet</th>
                                    <th>Regimental No</th>
                                    <th>Branch</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>P.Abdhl Khadeer</td>
                                    <td>AP18/SDA/521719</td>
                                    <td>ECE-A</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>N.Ajay Kumar Reddy</td>
                                    <td>AP18/SDA/521720</td>
                                    <td>CSIT-A</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>K.Balaji</td>
                                    <td>AP18/SDA/521721</td>
                                    <td>ECE-A</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>M.Charan Teja</td>
                                    <td>AP18/SDA/521722</td>
                                    <td>MECH-A</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>T.Chinna Subba Reddy</td>
                                    <td>AP18/SDA/521723</td>
                                    <td>MECH-A</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>M.Devan Dilip</td>
                                    <td>AP18/SDA/521724</td>
                                    <td>EEE-A</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>K.Govardhan</td>
                                    <td>AP18/SDA/521725</td>
                                    <td>CSE-A</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>B.Harikrishna</td>
                                    <td>AP18/SDA/521726</td>
                                    <td>CIVIL</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>B.Harkrishna</td>
                                    <td>AP18/SDA/521727</td>
                                    <td>ECE-A</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>k.Hari Prasad</td>
                                    <td>AP18/SDA/521728</td>
                                    <td>EEE-A</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>M.Jaswanth</td>
                                    <td>AP18/SDA/521729</td>
                                    <td>MECH-A</td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td>B.Kiran Kumar</td>
                                    <td>AP18/SDA/521730</td>
                                    <td>CSE-A</td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td>K.Kiran Kumar</td>
                                    <td>AP18/SDA/521731</td>
                                    <td>CSE-A</td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td>B.Lakshmi Chennakesava</td>
                                    <td>AP18/SDA/521732</td>
                                    <td>MECH-A</td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td>K.Maheshwar Reddy</td>
                                    <td>AP18/SDA/521733</td>
                                    <td>ECE-E</td>
                                </tr>
                                <tr>
                                    <td>16</td>
                                    <td>S.Masthan suhail</td>
                                    <td>AP18/SDA/521734</td>
                                    <td>ECE-B</td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td>K.Mohammed Shoyab</td>
                                    <td>AP18/SDA/521735</td>
                                    <td>EEE-B</td>
                                </tr>
                                <tr>
                                    <td>18</td>
                                    <td>O.Navaneeswar Reddy</td>
                                    <td>AP18/SDA/521736</td>
                                    <td>MECH-B</td>
                                </tr>
                                <tr>
                                    <td>19</td>
                                    <td>G.Nawaz</td>
                                    <td>AP18/SDA/521737</td>
                                    <td>CIVIL</td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td>D.Pavan Kumar Reddy</td>
                                    <td>AP18/SDA/521738</td>
                                    <td>CSE-D</td>
                                </tr>
                                <tr>
                                    <td>21</td>
                                    <td>S.Rupesh</td>
                                    <td>AP18/SDA/521739</td>
                                    <td>CSIT-B</td>
                                </tr>
                                <tr>
                                    <td>22</td>
                                    <td>I. Sai Venkatesh</td>
                                    <td>AP18/SDA/521740</td>
                                    <td>CSIT-B</td>
                                </tr>
                                <tr>
                                    <td>23</td>
                                    <td>T.Sasidhar</td>
                                    <td>AP18/SDA/521741</td>
                                    <td>MECH-C</td>
                                </tr>
                                <tr>
                                    <td>24</td>
                                    <td>P.sreenath</td>
                                    <td>AP18/SDA/521742</td>
                                    <td>ECE-D</td>
                                </tr>
                                <tr>
                                    <td>25</td>
                                    <td>R.Sreenath</td>
                                    <td>AP18/SDA/521743</td>
                                    <td>MECH-B</td>
                                </tr>
                                <tr>
                                    <td>26</td>
                                    <td>S.Sohail Basha</td>
                                    <td>AP18/SDA/521744</td>
                                    <td>EEE-B</td>
                                </tr>
                                <tr>
                                    <td>27</td>
                                    <td>S.Sumanth</td>
                                    <td>AP18/SDA/521745</td>
                                    <td>EEE-B</td>
                                </tr>
                                <tr>
                                    <td>28</td>
                                    <td>P.Teja Vardhan</td>
                                    <td>AP18/SDA/521746</td>
                                    <td>ECE-D</td>
                                </tr>
                                <tr>
                                    <td>29</td>
                                    <td>R.Tarakeswara Reddy</td>
                                    <td>AP18/SDA/521747</td>
                                    <td>MECH-C</td>
                                </tr>
                                <tr>
                                    <td>30</td>
                                    <td>B.Vinay Kumar</td>
                                    <td>AP18/SDA/521748</td>
                                    <td>MECH-C</td>
                                </tr>
                                <tr>
                                    <td>31</td>
                                    <td>M.Yashwanth</td>
                                    <td>AP18/SDA/521749</td>
                                    <td>CSE-D</td>
                                </tr>
                                <tr>
                                    <td>32</td>
                                    <td>P.Bhavana</td>
                                    <td>AP18/SWA/521750</td>
                                    <td>ECE-A</td>
                                </tr>
                                <tr>
                                    <td>33</td>
                                    <td>T.Manasa</td>
                                    <td>AP18/SWA/521751</td>
                                    <td>ECE-B</td>
                                </tr>
                                <tr>
                                    <td>34</td>
                                    <td>N.Mounika</td>
                                    <td>AP18/SWA/521752</td>
                                    <td>EEE-A</td>
                                </tr>
                                <tr>
                                    <td>35</td>
                                    <td>K.Ramya</td>
                                    <td>AP18/SWA/521753</td>
                                    <td>ECE-C</td>
                                </tr>
                                <tr>
                                    <td>36</td>
                                    <td>N.Sowmya</td>
                                    <td>AP18/SWA/521754</td>
                                    <td>EEE-A</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="gallery-section sub-tab-content" id="tab-11">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="ncc-details">
                <div class="ncc-tab-content">
                    <h3>NATIONAL CADET CORPS: 2017-2018</h3>
                    <div class="faculty-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Regimental No</th>
                                    <th>Name of the Cadet</th>
                                    <th>YEAR</th>
                                    <th>BRANCH/ SEC</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>AP17/SD/521275</td>
                                    <td>L.G.AKHIL</td>
                                    <td>1st.B.Tech</td>
                                    <td>IT</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>AP17/SD/521276</td>
                                    <td>K.ARBAZ</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>AP17/SD/521277</td>
                                    <td>B.ARUN KUMAR</td>
                                    <td>1st.B.Tech</td>
                                    <td>EEE-A</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>AP17/SD/521278</td>
                                    <td>DHAMARAESHWARA.M</td>
                                    <td>1st.B.Tech</td>
                                    <td>CSE</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>AP17/SD/521279</td>
                                    <td>HEMANTH KUMAR REDDY.B</td>
                                    <td>1st.B.Tech</td>
                                    <td>CSE-D</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>AP17/SD/521280</td>
                                    <td>HEMANTH KUMAR REDDY.S</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-A</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>AP17/SD/521281</td>
                                    <td>HIMA TEJA.M</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>AP17/SD/521282</td>
                                    <td>KIRAN KUMAR.D</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-B</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>AP17/SD/521283</td>
                                    <td>KISHORE KUMAR REDDDY.P</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-E</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>AP17/SD/521284</td>
                                    <td>MAHESH.G</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>AP17/SD/521285</td>
                                    <td>MAHESH.M</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td>AP17/SD/521286</td>
                                    <td>NARESH.K</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-B</td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td>AP17/SD/521287</td>
                                    <td>NARESH.K</td>
                                    <td>1st.B.Tech</td>
                                    <td>EEE-A</td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td>AP17/SD/521288</td>
                                    <td>NAVEEN KUMAR.M</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td>AP17/SD/521289</td>
                                    <td>NIKHIL.Z</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>16</td>
                                    <td>AP17/SD/521290O</td>
                                    <td>M PRAKASH.N</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-F</td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td>AP17/SD/521291</td>
                                    <td>PAVAN KUMAR.B</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>18</td>
                                    <td>AP17/SD/521292</td>
                                    <td>PAVAN KALYAN.M</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-B</td>
                                </tr>
                                <tr>
                                    <td>19</td>
                                    <td>AP17/SD/521293</td>
                                    <td>PRUDHVI RAJU.D</td>
                                    <td>1st.B.Tech</td>
                                    <td>CSE-D</td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td>AP17/SD/521294</td>
                                    <td>RAKESH.K</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC</td>
                                </tr>
                                <tr>
                                    <td>21</td>
                                    <td>AP17/SD/521295</td>
                                    <td>RAVI TEJA.K</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC</td>
                                </tr>
                                <tr>
                                    <td>22</td>
                                    <td>AP17/SD/521296</td>
                                    <td>SAI TEJA.M</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE</td>
                                </tr>
                                <tr>
                                    <td>23</td>
                                    <td>AP17/SD/521297</td>
                                    <td>SATHISH KUMAR.K</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-F</td>
                                </tr>
                                <tr>
                                    <td>24</td>
                                    <td>AP17/SD/521298</td>
                                    <td>THEJA.A</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE</td>
                                </tr>
                                <tr>
                                    <td>25</td>
                                    <td>AP17/SD/521299</td>
                                    <td>UDAY KUMAR.N</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE</td>
                                </tr>
                                <tr>
                                    <td>26</td>
                                    <td>AP17/SD/521300</td>
                                    <td>VASANTH KUMAR REDDY.CH</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC-C</td>
                                </tr>
                                <tr>
                                    <td>27</td>
                                    <td>AP17/SD/521301VEDA</td>
                                    <td>VYAS.T</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE</td>
                                </tr>
                                <tr>
                                    <td>28</td>
                                    <td>AP17/SD/521242</td>
                                    <td>VENU MADHAV.K</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-D</td>
                                </tr>
                                <tr>
                                    <td>29</td>
                                    <td>AP17/SD/521247</td>
                                    <td>VENKAT KALYAN.J</td>
                                    <td>1st.B.Tech</td>
                                    <td>MEC</td>
                                </tr>
                                <tr>
                                    <td>30</td>
                                    <td>AP17/SD/521248</td>
                                    <td>ZEESHAN ALI.S</td>
                                    <td>1st.B.Tech</td>
                                    <td>EEE-B</td>
                                </tr>
                                <tr>
                                    <td>31</td>
                                    <td>AP17/SW/521302</td>
                                    <td>R.DEEPTHI</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-A</td>
                                </tr>
                                <tr>
                                    <td>32</td>
                                    <td>AP17/SW/521303</td>
                                    <td>B.PRAVALLIKA REDDY</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-C</td>
                                </tr>
                                <tr>
                                    <td>33</td>
                                    <td>AP17/SW/521304</td>
                                    <td>B.PRATHIBHA</td>
                                    <td>1st.B.Tech</td>
                                    <td>ECE-C</td>
                                </tr>
                                <tr>
                                    <td>34</td>
                                    <td>AP17/SW/521305</td>
                                    <td>M.POOJA CHOWDARY</td>
                                    <td>1st.B.Tech</td>
                                    <td>CSE-B</td>
                                </tr>
                                <tr>
                                    <td>35</td>
                                    <td>AP17/SW/521306</td>
                                    <td>N.PRANEETHA</td>
                                    <td>1st.B.Tech</td>
                                    <td>CS.IT</td>
                                </tr>
                                <tr>
                                    <td>36</td>
                                    <td>AP17/SW/521307</td>
                                    <td>O.SAI LAKSHMI</td>
                                    <td>1st.B.Tech</td>
                                    <td>IT</td>
                                </tr>
                                <tr>
                                    <td>37</td>
                                    <td>AP17/SW/521308</td>
                                    <td>M.TEJASWINI</td>
                                    <td>1st.B.Tech</td>
                                    <td>EEE-B</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="gallery-section sub-tab-content" id="tab-12">
        <div class="container">
            <!--<div class="heading">NCC</div>-->
            <div class="ncc-details">
                <div class="ncc-tab-content">
                    <h3>NATIONAL CADET CORPS: 2016-2017</h3>
                    <div class="faculty-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Regimental No</th>
                                    <th>Name of the Cadet</th>
                                    <th>BRANCH/ SEC</th>
                                    <th>YEAR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Ap16/SW/521241</td>
                                    <td>D.Anusha</td>
                                    <td>ECE-E</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Ap16/SW/521243</td>
                                    <td>D.Dharshini</td>
                                    <td>ECE-C</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Ap16/SW/521244</td>
                                    <td>R.Gnana Prasoona</td>
                                    <td>CIVIL</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Ap16/SW/521245</td>
                                    <td>N.Jhansi</td>
                                    <td>ECE-F</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Ap16/SW/521246</td>
                                    <td>N.Keerthana Reddy</td>
                                    <td>CIVIL</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>Ap16/SW/521249</td>
                                    <td>M.Nandini</td>
                                    <td>ECE-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>Ap16/SW/521250</td>
                                    <td>C.yuthi</td>
                                    <td>ECE-F</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>Ap16/SD/521251</td>
                                    <td>T.Ahmed Basha</td>
                                    <td>CSE-D</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>Ap16/SD/521252</td>
                                    <td>N.Anand kumar</td>
                                    <td>ECE-E</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>Ap16/SD/521253</td>
                                    <td>S.Girish</td>
                                    <td>ECE-E</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>Ap16/SD/521254</td>
                                    <td>N.Harsha vardhan Reddy</td>
                                    <td>ECE-A</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td>Ap16/SD/521255</td>
                                    <td>B.Jaswanth kumar reddy</td>
                                    <td>EEE-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td>Ap16/SD/521256</td>
                                    <td>S.Jaya prakash</td>
                                    <td>ECE-D</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td>Ap16/SD/521257</td>
                                    <td>B.Jitendra Reddy</td>
                                    <td>EEE-A</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>15</td>
                                    <td>Ap16/SD/521258</td>
                                    <td>V.Mohammad Rafi</td>
                                    <td>MECH-A</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>16</td>
                                    <td>Ap16/SD/521259</td>
                                    <td>K.Nagendra babu</td>
                                    <td>ECE-D</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>17</td>
                                    <td>Ap16/SD/521260</td>
                                    <td>E.Naveen Kumar</td>
                                    <td>MEC-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>18</td>
                                    <td>Ap16/SD/521261</td>
                                    <td>V.P.Naveen</td>
                                    <td>EEE-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>19</td>
                                    <td>Ap16/SD/521262</td>
                                    <td>C.Obulesu</td>
                                    <td>ECE-D</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>20</td>
                                    <td>Ap16/SD/521263</td>
                                    <td>D.Obulesu Raju</td>
                                    <td>EEE-A</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>21</td>
                                    <td>Ap16/SD/521264</td>
                                    <td>G.Pavan kumar Reddy</td>
                                    <td>CSE-D</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>22</td>
                                    <td>Ap16/SD/521265</td>
                                    <td>S.Prudhvi</td>
                                    <td>CSE-A</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>23</td>
                                    <td>Ap16/SD/521266</td>
                                    <td>Y.Reddeiah</td>
                                    <td>ECE-D</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>24</td>
                                    <td>Ap16/SD/521267</td>
                                    <td>G.Sai Pavan</td>
                                    <td>EEE-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>25</td>
                                    <td>Ap16/SD/521268</td>
                                    <td>J.Sreenivas sriram</td>
                                    <td>ECE-C</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>26</td>
                                    <td>Ap16/SD/521269</td>
                                    <td>Shyam Sundar</td>
                                    <td>CSE-C</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>27</td>
                                    <td>Ap16/SD/521270</td>
                                    <td>P.Sudharshan</td>
                                    <td>CSE-C</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>28</td>
                                    <td>Ap16/SD/521271</td>
                                    <td>E.Venkata Lakshmi Reddy</td>
                                    <td>ECE-F</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>29</td>
                                    <td>Ap16/SD/521272</td>
                                    <td>K.V. Sai Prakash</td>
                                    <td>MECH-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>30</td>
                                    <td>Ap16/SD/521273</td>
                                    <td>B.Vivekananda Reddy</td>
                                    <td>ECE-F</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                                <tr>
                                    <td>31</td>
                                    <td>Ap16/SD/521274</td>
                                    <td>N.Yugal Kishore</td>
                                    <td>MECH-B</td>
                                    <td>2nd B.TECH</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection