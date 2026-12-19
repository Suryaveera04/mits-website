<?php



use Illuminate\Support\Facades\Route;



/*

|

| Web Routes

|

|

| Here is where you can register web routes for your application. These

| routes are loaded by the RouteServiceProvider within a group which

| contains the "web" middleware group. Now create something great!

|

*/



/* Route::get('/', function () {

    return view('welcome');

}); */



Auth::routes();



Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('main');



Route::get('/about-us', [App\Http\Controllers\AboutController::class, 'index'])->name('about-us');

/* Forms */

Route::post('/submitForm', [App\Http\Controllers\FormController::class, 'submitForm'])->name('form.submitForm');

//placement
Route::get('/placement/{id}', [App\Http\Controllers\PlaceController::class, 'index'])->name('place.view');

//InternationalFaculty
Route::get('/internationalfaculty', [App\Http\Controllers\InternationalFacultyController::class, 'index'])->name('internationalfaculty.view');

//Criterion
Route::get('/criterion/{id}', [App\Http\Controllers\CriterionController::class, 'index'])->name('Criterion.view');

//Book publication
Route::get('/book-publication', [App\Http\Controllers\BookPublicationController::class, 'index'])->name('bookPublication.view');

//ResearchPublication
Route::get('/research-publication', [App\Http\Controllers\ResearchPublicationController::class, 'index'])->name('researchpublication.view');


//gallery 
Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.view');

//Department
Route::get('/department/{id}', [App\Http\Controllers\DepartmentController::class, 'index'])->name('department.view');


//contact us
Route::get('/contactus', [App\Http\Controllers\ContactUsController::class, 'index'])->name('contact.view');



// Route::get('/example', function() {

//   return view('content.example');

// })->name('example');





Route::view('admin-front','staticcontent.admin')->name('admin-front');

Route::view('training-placement-cell','staticcontent.training-placement-cell')->name('training-placement-cell');

Route::view('ugc-autonomous','staticcontent.ugc-autonomous')->name('ugc-autonomous');

Route::view('approved-by-aicte-new-delhi','staticcontent.aicte')->name('approved-by-aicte-new-delhi');

Route::view('affiliated-to-jntua-ananthapuramu','staticcontent.jntuaaffilation')->name('affiliated-to-jntua-ananthapuramu');

Route::view('accredited-by-nba-for-civil-cse-ece-eee-me-mbamca','staticcontent.nba')->name('accredited-by-nba-for-civil-cse-ece-eee-me-mbamca');

Route::view('world-bank-funded-institute','staticcontent.teqip')->name('world-bank-funded-institute');

Route::view('recognised-research-centre','staticcontent.research')->name('recognised-research-centre');

Route::view('recognised-by-ugc-under-the-sections-2-f-and-12-b-of-the-ugc-act-1956','staticcontent.recog_College')->name('recognised-by-ugc-under-the-sections-2-f-and-12-b-of-the-ugc-act-1956');

//Route::view('recognised-as-scientificindustrial-research-organization-by-dsir-of-dst','staticcontent.recognised-as-scientificindustrial-research-organization-by-dsir-of-dst')->name('recognised-as-scientificindustrial-research-organization-by-dsir-of-dst');

Route::view('iso','staticcontent.iso')->name('iso`');

Route::view('nirf','staticcontent.nirf')->name('nirf`');

Route::view('teqip-ii','staticcontent.teqip-ii')->name('teqip-ii');

Route::view('organogram','staticcontent.organogram')->name('organogram');

Route::view('admissions','staticcontent.admissions')->name('admissions');

Route::view('programmess-offered','staticcontent.programmess-offered')->name('programmess-offered');

Route::view('international-admissions','staticcontent.international-admissions')->name('international-admissions');

Route::view('enquiry-form','staticcontent.enquiry-form')->name('enquiry-form');

Route::view('progarmmes','staticcontent.progarmmes')->name('progarmmes');

Route::view('civil-engineering','staticcontent.civil-engineering')->name('civil-engineering');

Route::view('mech','staticcontent.mech')->name('mech');

Route::view('bsh','staticcontent.bsh')->name('bsh');

Route::view('management-studies','staticcontent.management-studies')->name('management-studies');

Route::view('computer-applications','staticcontent.computer-applications')->name('computer-applications');

Route::view('computer-science-engineering','staticcontent.computer-science-engineering')->name('computer-scienceengineering');

Route::view('computer-science-technology','staticcontent.computer-science-technology')->name('computer-sciencetechnology');

Route::view('electronicscommunication-engineering','staticcontent.electronicscommunication-engineering')->name('electronicscommunication-engineering');

Route::view('electricalelectronics-engineering','staticcontent.electricalelectronics-engineering')->name('electricalelectronics-engineering');

Route::view('ugc-autonomous-exam-portal','staticcontent.ugc-autonomous-exam-portal')->name('ugc-autonomous-exam-portal');

Route::view('contact-us','staticcontent.contact-us')->name('contact-us');

Route::view('exam-portals-ugpg','staticcontent.exam-portals-ugpg')->name('exam-portals-ugpg');

Route::view('obe','staticcontent.obe')->name('obe');

Route::view('international-relations','staticcontent.international-relations')->name('international-relations');

Route::view('udaan','staticcontent.udaan')->name('udaan');

Route::view('s3','staticcontent.s3')->name('s3');

Route::view('placements','staticcontent.placements')->name('placements');

Route::view('trainingplacement-cell','staticcontent.trainingplacement-cell')->name('trainingplacement-cell');

Route::view('procedure','staticcontent.procedure')->name('procedure');

Route::view('training-calender','staticcontent.training-calender')->name('training-calender');

Route::view('interview-preparation','staticcontent.interview-preparation')->name('interview-preparation');

Route::view('online-practice-links','staticcontent.online-practice-links')->name('online-practice-links');

Route::view('our-recruiters','staticcontent.our-recruiters')->name('');

Route::view('contact','staticcontent.contact')->name('contact');

//Route::view('about-us','staticcontent.about-us')->name('about-us');

Route::view('prepration','staticcontent.prepration')->name('prepration');

Route::view('tips','staticcontent.tips')->name('tips');

Route::view('campus-recruirment','staticcontent.campus-recruirment')->name('campus-recruirment');

Route::view('resume-writing','staticcontent.resume-writing')->name('resume-writing');

Route::view('career','staticcontent.carrer')->name('career');

Route::view('mits-positions-offered','staticcontent.mits-positions-offered')->name('mits-positions-offered');

Route::view('international-faculty','staticcontent.international-faculty')->name('international-faculty');

Route::view('visiting-faculty','staticcontent.visiting-faculty')->name('visiting-faculty');

Route::view('jrf','staticcontent.jrf')->name('jrf');

Route::view('benefits','staticcontent.benefits')->name('benefits');

Route::view('apply','staticcontent.apply')->name('apply');

Route::view('press-release','staticcontent.press-release')->name('press-release');

Route::view('hr-consultancy','staticcontent.hr-consultancy')->name('hr-consultancy');

Route::view('contact','staticcontent.contact')->name('contact');

Route::view('research','staticcontent.research')->name('research');

Route::view('sanctioned-research-projects','staticcontent.sanctioned-research-projects')->name('sanctioned-research-projects');

Route::view('designs','staticcontent.designs')->name('designs');

Route::view('research-publications','staticcontent.research-publications')->name('research-publications');

Route::view('research-facilities','staticcontent.research-facilities')->name('research-facilities');

Route::view('book-publications','staticcontent.book-publications')->name('book-publications');

Route::view('funded-programs-organized','staticcontent.funded-programs-organized')->name('funded-programs-organized');

Route::view('research-policy','staticcontent.research-policy')->name('research-policy');

Route::view('sci-journal-list','staticcontent.sci-journal-list')->name('sci-journal-list');

Route::view('ugc-list-of-journals','staticcontent.ugc-list-of-journals')->name('ugc-list-of-journals');

Route::view('r-d-univ-circulars','staticcontent.r-d-univ-circulars')->name('r-d-univ-circulars');

Route::view('mits-benefits','staticcontent.mits-benefits')->name('mits-benefits');

Route::view('funding-agencies','staticcontent.funding-agencies')->name('funding-agencies');

Route::view('scientific-sites','staticcontent.scientific-sites')->name('scientific-sites');

Route::view('writing-tips-for-projects','staticcontent.writing-tips-for-projects')->name('writing-tips-for-projects');

Route::view('sharp-program','staticcontent.sharp-program')->name('sharp-program');

Route::view('code-of-ethics','staticcontent.code-of-ethics')->name('code-of-ethics');

Route::view('library','staticcontent.library')->name('library');

Route::view('home','staticcontent.home')->name('home');

Route::view('library-resources','staticcontent.library-resources')->name('library-resources');

Route::view('e-journals','staticcontent.e-journals')->name('e-journals');

Route::view('achievements','staticcontent.achievements')->name('achievements');

Route::view('events','staticcontent.events')->name('events');

Route::view('contact-us','staticcontent.contact-us')->name('contact-us');

Route::view('swc','staticcontent.swc')->name('swc');

Route::view('home','staticcontent.home')->name('home');

Route::view('scholarship-circulars','staticcontent.scholarship-circulars')->name('scholarship-circulars');

Route::view('forms','staticcontent.forms')->name('forms');

Route::view('events','staticcontent.events')->name('events');

Route::view('facilities','staticcontent.facilities')->name('facilities');

Route::view('awards-incentives','staticcontent.awards-incentives')->name('awards-incentives');

Route::view('student-activity-center-sac','staticcontent.student-activity-center-sac')->name('student-activity-center-sac');

Route::view('jnana-bhumi-scholarship','staticcontent.jnana-bhumi-scholarship')->name('jnana-bhumi-scholarship');

Route::view('vidya-lakshmi-portal','staticcontent.vidya-lakshmi-portal')->name('vidya-lakshmi-portal');

Route::view('contact-us','staticcontent.contact-us')->name('contact-us');

Route::view('paarc','staticcontent.paarc')->name('paarc');

Route::view('nss','staticcontent.nss')->name('nss');

Route::view('ncc','staticcontent.ncc')->name('ncc');

Route::view('icc','staticcontent.icc')->name('icc');

Route::view('wec','staticcontent.wec')->name('wec');

Route::view('ieee','staticcontent.ieee')->name('ieee');

Route::view('iiic','staticcontent.iiic')->name('iiic');

Route::view('ed','staticcontent.ed')->name('ed');

Route::view('iste','staticcontent.iste')->name('iste');

Route::view('sdc','staticcontent.sdc')->name('sdc');

Route::view('csi','staticcontent.csi')->name('csi');

Route::view('grc','staticcontent.grc')->name('grc');

Route::view('anti-ragging','staticcontent.anti-ragging')->name('anti-ragging');

Route::view('minority-cell','staticcontent.minority-cell')->name('minority-cell');

Route::view('sc-st-cell','staticcontent.sc-st-cell')->name('sc-st-cell');

Route::view('uhv-cell','staticcontent.uhv-cell')->name('uhv-cell');

Route::view('gallery','staticcontent.gallery')->name('gallery');

Route::view('naac','staticcontent.naac')->name('naac');

Route::view('cycle-1','staticcontent.cycle-1')->name('cycle-1');

Route::view('reassessment-2020','staticcontent.reassessment-2020')->name('reassessment-2020');

Route::view('iqac','staticcontent.iqac')->name('iqac');

Route::view('dvv-clarifications-quantitative-metrics','staticcontent.dvv-clarifications-quantitative-metrics')->name('dvv-clarifications-quantitative-metrics');

Route::view('dvv-clarifications-extended-profile','staticcontent.dvv-clarifications-extended-profile')->name('dvv-clarifications-extended-profile');

Route::view('sss-survey','staticcontent.sss-survey')->name('sss-survey');

Route::view('criterion-1','staticcontent.criterion-1')->name('criterion-1');

Route::view('criterion-2','staticcontent.criterion-2')->name('criterion-2');

Route::view('criterion-3','staticcontent.criterion-3')->name('criterion-3');

Route::view('criterion-4','staticcontent.criterion-4')->name('criterion-4');

Route::view('criterion-5','staticcontent.criterion-5')->name('criterion-5');

Route::view('criterion-6','staticcontent.criterion-6')->name('criterion-6');

Route::view('criterion-7','staticcontent.criterion-7')->name('criterion-7');

Route::view('centers','staticcontent.centers')->name('centers');

Route::view('mandatory-disclosures','staticcontent.mandatory-disclosures')->name('mandatory-disclosures');

Route::view('nptel','staticcontent.nptel')->name('nptel');

Route::view('video-gallery','staticcontent.video-gallery')->name('video-gallery');

Route::view('picture-gallery','staticcontent.picture-gallery')->name('picture-gallery');

Route::view('facilities','staticcontent.facilities')->name('facilities');

Route::view('accreditations-affiliations','staticcontent.accreditations-affiliations')->name('accreditations-affiliations');

Route::view('place-8','staticcontent.place-8')->name('place-8');

Route::view('place-9','staticcontent.place-9')->name('place-9');

Route::view('place-10','staticcontent.place-10')->name('place-10');

Route::view('place-11','staticcontent.place-11')->name('place-11');

Route::view('place-12','staticcontent.place-12')->name('place-12');

Route::view('place-13','staticcontent.place-13')->name('place-13');

Route::view('place-14','staticcontent.place-14')->name('place-14');

Route::view('place-15','staticcontent.place-15')->name('place-15');

Route::view('place-16','staticcontent.place-16')->name('place-16');

Route::view('place-17','staticcontent.place-17')->name('place-17');

Route::view('place-18','staticcontent.place-18')->name('place-18');

Route::view('place-19','staticcontent.place-19')->name('place-19');

Route::view('place-20','staticcontent.place-20')->name('place-20');

Route::view('place-21','staticcontent.place-21')->name('place-21');

Route::view('place-22','staticcontent.place-22')->name('place-22');

