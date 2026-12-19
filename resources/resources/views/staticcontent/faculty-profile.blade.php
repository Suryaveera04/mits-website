 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Faculty Profile</h1>
    </div>

    <div class="placement-sec">
        <div class="container">
            <div class="faculty-member">
                <div class="d-flex flex-wrap">
                    <div class="member-left">
                        <img src="http://ibeesmedia.com/mits/public/uploads/contentpages/member-1.jpg" alt="">
                    </div>
                    <div class="member-right">
                         <div class="heading">Prof. Goutam Chakraborty</div>
                         <p>Qualification : Ph.D.</p>
                    </div>
                    
                </div>
            </div>
             <div class="heading">
               Details of Educational <br> <span>Qualification:</span> </span>
            </div>
            <div class="faculty-table">
                <table  class="table-striped">									 
                    <tr>
                        <th>Course</th>
                        <th >Specialization</th>
                        <th >Group</th>
                        <th >College Name/University</th>
                        <th >Year of Passing</th>
                        <!--<th >BT</th>-->
                        <!--<th >MCA</th>-->
                        <!--<th >MBA</th>-->
                        <!--<th>TOTAL</th>-->
                    </tr>            
                    <tr>
                       
                        <td>Ph.D.</td>
                        <td>Electrical Communication</td>
                        <td>Electrical Communication</td>
                        <td>Tohoku University, Japan</td>
                        <td>1993</td>
                    </tr>
                     <tr>
                       
                        <td>M.Tech</td>
                        <td>Computer Science</td>
                        <td>Computer Science</td>
                        <td>Calcutta University, Calcutta</td>
                        <td>1980</td>
                    </tr>
                     <tr>
                       
                        <td>B.Tech</td>
                        <td>Electrical Communication</td>
                        <td>Electrical Communication</td>
                        <td>Calcutta University, Calcutta</td>
                        <td>1978</td>
                    </tr>
                     <tr>
                       
                        <td>B.sc</td>
                        <td>Physics honours</td>
                        <td>B.Sc.</td>
                        <td>Presidency College, Calcutta University, Calcutta</td>
                        <td>1975</td>
                    </tr>
                     
                    
                </table>
            </div>
           
            <div class="memmber-appicaltion">
                <div class="heading">
               My Publications 
            </div>
             <div class="faculty-table">
                <table  class="table-striped">									 
                    <tr>
                        <th>S.No</th>
                        <th >Title of the Paper</th>
                        <th >Full Details of Journal Name / Conference Name, Volume number, page number, Date</th>
                        <!--<th >College Name/University</th>-->
                        <!--<th >Year of Passing</th>-->
                        
                    </tr>            
                    <tr>
                        <td>1</td>
                        <td>"A Novel Item Cluster-Based Collaborative Filtering Recommendation System,"</td>
                        <td>The review of Socionetwork Strategies, volume 15, pages 327-346, Springer, August 2021. https://doi.org/10.1007/s12626-021-00084-7</td>
                       
                    </tr>
                     <tr>
                        <td>2</td>
                        <td>"Automatic prognosis of lung cancer using heterogeneous deep learning models for nodule detection and eliciting its morphological features."</td>
                        <td>Applied Intelligence, 51, pages: 2471-2484, 2021, Springer. https://doi.org/10.1007/s10489-020-01990-z</td>
                       
                    </tr>
                    
                     
                    
                </table>
            </div>
            </div>
        </div>
    </div>
    <div class="become-insturctor home-join-sec" style="background-image: url('http://ibeesmedia.com/mits/public/uploads/homepage/ec95ada1c1cf97172749917491f62955.jpg">
        <div class="container flex">
            <div class="cont-left">
                <h3>Like to become an instructor?</h3>
                <div class="text">
                    <p></p><p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p><p></p>
                </div>
                
            </div>
            <div class="cont-right">
            <a href="#">GET STRATED NOW</a>
            </div>  
        </div>
</div>
@endsection 
