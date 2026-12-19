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

Route::get('/departments', [App\Http\Controllers\AllDepartmentController::class, 'index'])->name('departments.view');
Route::get('/department/{id}', [App\Http\Controllers\DepartmentController::class, 'index'])->name('department.view');


//contact us
Route::get('/contactus', [App\Http\Controllers\ContactUsController::class, 'index'])->name('contactus.view');


//Mainfesto
Route::get('/mainfesto', [App\Http\Controllers\MainfestoController::class, 'index'])->name('mainfesto.view');


//Placement
Route::get('/placement', [App\Http\Controllers\PlacementController::class, 'index'])->name('placement.view');

//Career
Route::get('/career', [App\Http\Controllers\CareerController::class, 'index'])->name('career.view');
Route::get('/career-contact', [App\Http\Controllers\CareerController::class, 'careercontact'])->name('career-contact.view');


//Admisson
Route::get('/admisson', [App\Http\Controllers\AdmissonController::class, 'index'])->name('admisson.view');

//ourRecruiters
Route::get('/recruiters', [App\Http\Controllers\OurRecrutierController::class, 'index'])->name('recruiters.view');


//MitsController
Route::get('/mits-benefits', [App\Http\Controllers\MitsController::class, 'index'])->name('mits.view');

//26-10-2022
//presscontroller
Route::get('/press', [App\Http\Controllers\PressController::class, 'index'])->name('press.view');


//Administration
Route::get('/administration', [App\Http\Controllers\AdministrationController::class, 'index'])->name('administration.view');


//CSi
Route::get('/csi-content', [App\Http\Controllers\CSIController::class, 'index'])->name('csi.view');


//minoritycell
Route::get('/minoritycell', [App\Http\Controllers\MinorityCellController::class, 'index'])->name('minoritycell.view');


//Anti-raging
Route::get('/anti-raging', [App\Http\Controllers\AntiRagingController::class, 'index'])->name('antiRaging.view');


//Designs
Route::get('/design', [App\Http\Controllers\DesignsController::class, 'index'])->name('design.view');


//Tips
Route::get('/tips', [App\Http\Controllers\TipsController::class, 'index'])->name('tips.view');


//News
Route::get('/news/{id}', [App\Http\Controllers\NewsDetailsController::class, 'index'])->name('news.view');

//library
Route::get('/lib', [App\Http\Controllers\LibraryController::class, 'index'])->name('lib.view');


//swc
Route::get('/swc', [App\Http\Controllers\SwcController::class, 'index'])->name('swc.view');

//training calender
Route::get('/trainingcalender', [App\Http\Controllers\TrainingCalenderController::class, 'index'])->name('trainingcalender.view');


//ugc
Route::get('/ugc-list-of-journals', [App\Http\Controllers\UgcController::class, 'index'])->name('ugc-list-of-journals.view');


//InternationalAdmissionController
Route::get('/international-admission', [App\Http\Controllers\InternationalAdmissionController::class, 'index'])->name('international-admission.view');

//obe
Route::get('/obe', [App\Http\Controllers\ObeController::class, 'index'])->name('obe.view');


//code of Ethic
Route::get('/code-of-ethics', [App\Http\Controllers\CodeofEthicController::class, 'index'])->name('code-of-ethic.view');


//Icc
Route::get('/icc', [App\Http\Controllers\IccController::class, 'index'])->name('icc.view');

//procedure
Route::get('/procedure', [App\Http\Controllers\ProcedureController::class, 'index'])->name('icc.view');


//interview-preparation 
Route::get('/interview-preparation', [App\Http\Controllers\InterviewController::class, 'index'])->name('interviewpreparation.view');


//online Prctice link
Route::get('/online-practice-links', [App\Http\Controllers\OnlinePracticeLinkController::class, 'index'])->name('interviewpreparation.view');

//Ugc Exam Portal
Route::get('/ugc-autonomous-exam-portal', [App\Http\Controllers\UgcExamPortalController::class, 'index'])->name('ugc-autonomous-exam-portal.view');

//mits-positions-offered
Route::get('/mits-positions-offered', [App\Http\Controllers\PositionsOfferedController::class, 'index'])->name('mits-positions-offered.view');

//nacc
Route::get('/naac', [App\Http\Controllers\NaacController::class, 'index'])->name('naac.view');

//Sc St 
Route::get('/sc-st-cell', [App\Http\Controllers\ScStCellController::class, 'index'])->name('sc-st-cell.view');

//Paarc Cell
Route::get('/paarc-cell', [App\Http\Controllers\PaarcCellController::class, 'index'])->name('paarc-cell.view');

//nss
Route::get('/nss', [App\Http\Controllers\NssController::class, 'index'])->name('nss.view');


//Programmes Offered
Route::get('/progarmme', [App\Http\Controllers\ProgrammesOfferedController::class, 'index'])->name('nss.view');


//Sdc Cell
Route::get('/sdc', [App\Http\Controllers\SdcController::class, 'index'])->name('sdc.view');

//nirf
Route::get('/nirf', [App\Http\Controllers\NirfController::class, 'index'])->name('nirf.view');

//teqip
Route::get('/teqip', [App\Http\Controllers\TeqipController::class, 'index'])->name('teqip.view');


//wec
Route::get('/wec', [App\Http\Controllers\WecCellController::class, 'index'])->name('wec.view');


//iiic
Route::get('/iiic', [App\Http\Controllers\IiicCellController::class, 'index'])->name('iiic.view');


//Ed cell
Route::get('/ed-cell', [App\Http\Controllers\EdCellController::class, 'index'])->name('ed-cell.view');


//Jntua exam portal
Route::get('/jntua-exam-potal', [App\Http\Controllers\JntuExamPortalController::class, 'index'])->name('jntua-exam-potal.view');

//Iste cell
Route::get('/iste', [App\Http\Controllers\IsteCellController::class, 'index'])->name('iste.view');


//Research
Route::get('/research', [App\Http\Controllers\ResearchController::class, 'index'])->name('reserch.view');

//affiliations
Route::get('/affiliations', [App\Http\Controllers\AffiliationsController::class, 'index'])->name('affiliations.view');

//International Relation
Route::get('/international-relations', [App\Http\Controllers\InternationalRelationsController::class, 'index'])->name('nternational-relations.view');

//researchproject
Route::get('/researchproject/{year}', [App\Http\Controllers\ResearchProjectsController::class, 'index'])->name('researchproject.view');
Route::get('/researchproject', [App\Http\Controllers\ResearchprojectListController::class, 'index'])->name('researchproject.view');


//swc
Route::get('/student-activity-center-sac', [App\Http\Controllers\StudentActivityCenterController::class, 'index'])->name('student-activity-center-sac.view');

//studentclub
Route::get('/studentclub', [App\Http\Controllers\StudentClubController::class, 'index'])->name('studentclub.view');


//Teaching Learning 
Route::get('/teaching-center', [App\Http\Controllers\TeachingLearningController::class, 'index'])->name('teaching-center.view');


//Facilities
Route::get('/facilities', [App\Http\Controllers\FacilitiesController::class, 'index'])->name('facilities.view');


//ieee
Route::get('/ieee', [App\Http\Controllers\IeeeCellController::class, 'index'])->name('ieee.view');


//Grc cell
Route::get('/grc', [App\Http\Controllers\GrcCellController::class, 'index'])->name('grc.view');

//uhv cell
Route::get('/uhv-cell', [App\Http\Controllers\UhvCellController::class, 'index'])->name('uhv-cell.view');

//Faculty profile
Route::get('/facultyprofile/{id}', [App\Http\Controllers\FacultyProfileController::class, 'index'])->name('facultyprofile.view');

//Mandatory
Route::get('/mandatory-disclosures', [App\Http\Controllers\MandatoryController::class, 'index'])->name('mandatory-disclosures.view');

//anti-plagiarism
Route::get('/anti-plagiarism', [App\Http\Controllers\AntiPlagiarismController::class, 'index'])->name('anti-plagiarism.view');

//innovation-center
Route::get('/innovation-center', [App\Http\Controllers\InnovationCenterController::class, 'index'])->name('innovation-center.view');

//funded-programs-organized
Route::get('/funded-programs-organized', [App\Http\Controllers\FundProgramController::class, 'index'])->name('funded-programs-organized.view');


//for contact form mail
Route::post('/contactform', 'App\Http\Controllers\ContactFormController@reactout');


//ncc cell
Route::get('/ncc', [App\Http\Controllers\NccController::class, 'index'])->name('ncc.view');


//Radio 90.8
Route::get('/radio-90', [App\Http\Controllers\RadioController::class, 'index'])->name('radio.view');

//Board
Route::get('/theboard', [App\Http\Controllers\TheBoardController::class, 'index'])->name('board.view');

//mijbrhome
Route::get('/mba', [App\Http\Controllers\MijbrHomeController::class, 'index'])->name('mijbrhome.view');


//JournalArchive
Route::get('/journal-archive', [App\Http\Controllers\JournalArchiveController::class, 'index'])->name('journal-archive.view');
Route::get('/journaldetails/{id}', [App\Http\Controllers\JournalArchiveController::class, 'journal'])->name('journaldetails.view');

//editorial-policy
Route::get('/editorial-policy', [App\Http\Controllers\EditorialPolicyController::class, 'index'])->name('editorial-policy.view');

//MijbrSubscription
Route::get('/subscription', [App\Http\Controllers\MijbrSubscriptionController::class, 'index'])->name('subscription.view');

//call for paper 
Route::get('/call-for-papers', [App\Http\Controllers\CallForPapersController::class, 'index'])->name('call-for-papers.view');

Route::get('/call-for-papers', [App\Http\Controllers\CallForPapersController::class, 'index'])->name('call-for-papers.view');

//funding-agencies
Route::get('/funding-agencies', [App\Http\Controllers\FundingAgenciesController::class, 'index'])->name('funding-agencies.view');

//sharp program
Route::get('sharp-program', [App\Http\Controllers\SharpProgramController::class, 'index'])->name('sharp-program.view');

//Nptel 
Route::get('nptel', [App\Http\Controllers\NptelController::class, 'index'])->name('npte.view');


//Patents
Route::get('Patents', [App\Http\Controllers\PatentController::class, 'index'])->name('Patents.view');

// Route::get('/example', function() {

//   return view('content.example');

// })->name('example');


Route::view('tamplate', 'template.tamplate')->name('tamplate`');

// Route::view('affiliations','content.affiliations')->name('affiliations`');
// Route::view('department-list','staticcontent.allDepartment')->name('allDepartment`');  
Route::view('affiliations-aicte', 'staticcontent.affiliations-aicte')->name('affiliations-aicte`');

Route::view('affiliations-ananthapuramu', 'staticcontent.affiliations-ananthapuramu')->name('affiliations-ananthapuramu`');

// Route::view('affiliations','staticcontent.affiliations')->name('affiliations`');

Route::view('jntua-exam-potal1', 'staticcontent.jntua-exam-potal')->name('jntua-exam-potal1`');

Route::view('ourPeople', 'staticcontent.ourPeople')->name('ourPeople`');

Route::view('faculty', 'staticcontent.faculty')->name('faculty`');

Route::view('placementcontact', 'staticcontent.placementcontact')->name('placementcontact`');

Route::view('digital-art', 'staticcontent.digitalArt3d')->name('digitalArt3d`');

Route::view('placentTest', 'staticcontent.placements')->name('placements`');

Route::view('faculty-profile', 'staticcontent.faculty-profile')->name('faculty-profile`');

Route::view('mainfesto1', 'staticcontent.mainfesto')->name('mainfesto`');

Route::view('admin-front', 'staticcontent.admin')->name('admin-front');

Route::view('training-placement-cell', 'staticcontent.training-placement-cell')->name('training-placement-cell');

Route::view('ugc-autonomous', 'staticcontent.ugc-autonomous')->name('ugc-autonomous');

Route::view('approved-by-aicte-new-delhi', 'staticcontent.aicte')->name('approved-by-aicte-new-delhi');

Route::view('affiliated-to-jntua-ananthapuramu', 'staticcontent.jntuaaffilation')->name('affiliated-to-jntua-ananthapuramu');

Route::view('accredited-by-nba-for-civil-cse-ece-eee-me-mbamca', 'staticcontent.nba')->name('accredited-by-nba-for-civil-cse-ece-eee-me-mbamca');

Route::view('world-bank-funded-institute', 'staticcontent.teqip')->name('world-bank-funded-institute');

Route::view('recognised-research-centre', 'staticcontent.research')->name('recognised-research-centre');

Route::view('recognised-by-ugc-under-the-sections-2-f-and-12-b-of-the-ugc-act-1956', 'staticcontent.recog_College')->name('recognised-by-ugc-under-the-sections-2-f-and-12-b-of-the-ugc-act-1956');

//Route::view('recognised-as-scientificindustrial-research-organization-by-dsir-of-dst','staticcontent.recognised-as-scientificindustrial-research-organization-by-dsir-of-dst')->name('recognised-as-scientificindustrial-research-organization-by-dsir-of-dst');

Route::view('iso', 'staticcontent.iso')->name('iso`');

Route::view('nirf1', 'staticcontent.nirf')->name('nirf1`');

Route::view('teqip-ii', 'staticcontent.teqip-ii')->name('teqip-ii');

Route::view('organogram', 'staticcontent.organogram')->name('organogram');

Route::view('admissions', 'staticcontent.admissions')->name('admissions');

Route::view('programmess-offered', 'staticcontent.programmess-offered')->name('programmess-offered');

Route::view('international-admissions', 'staticcontent.international-admissions')->name('international-admissions');

Route::view('enquiry-form', 'staticcontent.enquiry-form')->name('enquiry-form');

Route::view('progarmmes', 'staticcontent.progarmmes')->name('progarmmes');

Route::view('civil-engineering', 'staticcontent.civil-engineering')->name('civil-engineering');

Route::view('mech', 'staticcontent.mech')->name('mech');

Route::view('bsh', 'staticcontent.bsh')->name('bsh');

Route::view('bsh1', 'staticcontent.bsh1')->name('bsh1');

Route::view('basic-sciences-humanities', 'staticcontent.basic-sciences-humanities')->name('basic-sciences-humanities');

Route::view('management-studies', 'staticcontent.management-studies')->name('management-studies');

Route::view('computer-applications', 'staticcontent.computer-applications')->name('computer-applications');

Route::view('computer-science-engineering', 'staticcontent.computer-science-engineering')->name('computer-scienceengineering');

Route::view('computer-science-technology', 'staticcontent.computer-science-technology')->name('computer-sciencetechnology');

Route::view('electronicscommunication-engineering', 'staticcontent.electronicscommunication-engineering')->name('electronicscommunication-engineering');

Route::view('electricalelectronics-engineering', 'staticcontent.electricalelectronics-engineering')->name('electricalelectronics-engineering');

Route::view('ugc-autonomous-exam-portal1', 'staticcontent.ugc-autonomous-exam-portal')->name('ugc-autonomous-exam-portal1');

Route::view('contact-us', 'staticcontent.contact-us')->name('contact-us');

Route::view('exam-portals-ugpg', 'staticcontent.exam-portals-ugpg')->name('exam-portals-ugpg');

// Route::view('obe','staticcontent.obe')->name('obe');

// Route::view('international-relations','staticcontent.international-relations')->name('international-relations');

Route::view('udaan', 'staticcontent.udaan')->name('udaan');

Route::view('s3', 'staticcontent.s3')->name('s3');

Route::view('placements', 'staticcontent.placements')->name('placements');

Route::view('trainingplacement-cell', 'staticcontent.trainingplacement-cell')->name('trainingplacement-cell');

// Route::view('procedure','staticcontent.procedure')->name('procedure');

Route::view('training-calender', 'staticcontent.training-calender')->name('training-calender');

Route::view('interview-preparation1', 'staticcontent.interview-preparation')->name('interview-preparation');

// Route::view('online-practice-links','staticcontent.online-practice-links')->name('online-practice-links');

Route::view('our-recruiters', 'staticcontent.our-recruiters')->name('');

Route::view('contact', 'staticcontent.contact')->name('contact');

//Route::view('about-us','staticcontent.about-us')->name('about-us');

Route::view('prepration', 'staticcontent.prepration')->name('prepration');

Route::view('tip', 'staticcontent.tips')->name('tips');

Route::view('campus-recruirment', 'staticcontent.campus-recruirment')->name('campus-recruirment');

Route::view('resume-writing', 'staticcontent.resume-writing')->name('resume-writing');

Route::view('career1', 'staticcontent.carrer')->name('career');

Route::view('mitsbenefit1', 'staticcontent.mitsbenefit1')->name('mitsbenefit1');


Route::view('mits-positions-offered1', 'staticcontent.mits-positions-offered')->name('mits-positions-offered');

Route::view('international-faculty', 'staticcontent.international-faculty')->name('international-faculty');

Route::view('visiting-faculty', 'staticcontent.visiting-faculty')->name('visiting-faculty');

Route::view('jrf', 'staticcontent.jrf')->name('jrf');

Route::view('benefits', 'staticcontent.benefits')->name('benefits');
Route::view('special-recruitment-drive', 'staticcontent.special-recruitment-drive')->name('special-recruitment-drive');
Route::view('special-recruitment-drive-ca', 'staticcontent.special-recruitment-drive-ca')->name('special-recruitment-drive-ca');

Route::view('apply', 'staticcontent.apply')->name('apply');

Route::view('press-release', 'staticcontent.press-release')->name('press-release');

Route::view('hr-consultancy', 'staticcontent.hr-consultancy')->name('hr-consultancy');

Route::view('contact', 'staticcontent.contact')->name('contact');

// Route::view('research','staticcontent.research')->name('research');

Route::view('sanctioned-research-projects', 'staticcontent.sanctioned-research-projects')->name('sanctioned-research-projects');

Route::view('designs', 'staticcontent.designs')->name('designs');

Route::view('research-publications', 'staticcontent.research-publications')->name('research-publications');

Route::view('research-facilities', 'staticcontent.research-facilities')->name('research-facilities');

Route::view('book-publications', 'staticcontent.book-publications')->name('book-publications');

Route::view('funded-programs-organized1', 'staticcontent.funded-programs-organized')->name('funded-programs-organized1');

Route::view('research-policy', 'staticcontent.research-policy')->name('research-policy');

Route::view('sci-journal-list', 'staticcontent.sci-journal-list')->name('sci-journal-list');

// Route::view('ugc-list-of-journals1','staticcontent.ugc-list-of-journals')->name('ugc-list-of-journals');

Route::view('r-d-univ-circulars', 'staticcontent.r-d-univ-circulars')->name('r-d-univ-circulars');

//Route::view('mits-benefits','staticcontent.mits-benefits')->name('mits-benefits');

//Route::view('funding-agencies','staticcontent.funding-agencies')->name('funding-agencies');

Route::view('scientific-sites', 'staticcontent.scientific-sites')->name('scientific-sites');

Route::view('writing-tips-for-projects', 'staticcontent.writing-tips-for-projects')->name('writing-tips-for-projects');

// Route::view('sharp-program','staticcontent.sharp-program')->name('sharp-program');

// Route::view('code-of-ethics','staticcontent.code-of-ethics')->name('code-of-ethics');

// Route::view('library','staticcontent.library')->name('library');

Route::view('home', 'staticcontent.home')->name('home');

Route::view('library-resources', 'staticcontent.library-resources')->name('library-resources');

Route::view('e-journals', 'staticcontent.e-journals')->name('e-journals');

Route::view('achievements', 'staticcontent.achievements')->name('achievements');

Route::view('events', 'staticcontent.events')->name('events');

Route::view('contact-us', 'staticcontent.contact-us')->name('contact-us');

Route::view('swc1', 'staticcontent.swc')->name('swc1');

Route::view('home', 'staticcontent.home')->name('home');

Route::view('scholarship-circulars', 'staticcontent.scholarship-circulars')->name('scholarship-circulars');

Route::view('forms', 'staticcontent.forms')->name('forms');

Route::view('events', 'staticcontent.events')->name('events');

Route::view('facilities1', 'staticcontent.facilities')->name('facilities1');

Route::view('awards-incentives', 'staticcontent.awards-incentives')->name('awards-incentives');

// Route::view('student-activity-center-sac','staticcontent.student-activity-center-sac')->name('student-activity-center-sac');

Route::view('jnana-bhumi-scholarship', 'staticcontent.jnana-bhumi-scholarship')->name('jnana-bhumi-scholarship');

Route::view('vidya-lakshmi-portal', 'staticcontent.vidya-lakshmi-portal')->name('vidya-lakshmi-portal');

Route::view('contact-us', 'staticcontent.contact-us')->name('contact-us');

Route::view('Patents1', 'staticcontent.Patents')->name('Patents1');

Route::view('paarc', 'staticcontent.paarc')->name('paarc');

Route::view('nss1', 'staticcontent.nss')->name('nss1');

Route::view('ncc1', 'staticcontent.ncc')->name('ncc1');

// Route::view('icc','staticcontent.icc')->name('icc');

Route::view('wec1', 'staticcontent.wec')->name('wec1');

Route::view('ieee1', 'staticcontent.ieee')->name('ieee1');

Route::view('iiic1', 'staticcontent.iiic')->name('iiic1');

Route::view('ed', 'staticcontent.ed')->name('ed');

Route::view('iste1', 'staticcontent.iste')->name('iste1');

Route::view('sdc1', 'staticcontent.sdc')->name('sdc1');

Route::view('apssdc', 'staticcontent.apssdc')->name('apssdc');

Route::view('skill-development-centre', 'staticcontent.skill-development-centre')->name('skill-development-centre');

Route::view('csi', 'staticcontent.csi')->name('csi');

Route::view('grc1', 'staticcontent.grc')->name('grc1');

Route::view('nisp', 'staticcontent.nisp')->name('nisp');

Route::view('ipr', 'staticcontent.ipr')->name('ipr');

Route::view('anti-ragging', 'staticcontent.anti-ragging')->name('anti-ragging');

Route::view('minority-cell', 'staticcontent.minority-cell')->name('minority-cell');

// Route::view('sc-st-cell','staticcontent.sc-st-cell')->name('sc-st-cell');

// Route::view('uhv-cell','staticcontent.uhv-cell')->name('uhv-cell');

// Route::view('gallery','staticcontent.gallery')->name('gallery');

Route::view('naac1', 'staticcontent.naac')->name('naac1');

Route::view('cycle-1', 'staticcontent.cycle-1')->name('cycle-1');

Route::view('reassessment-2020', 'staticcontent.reassessment-2020')->name('reassessment-2020');

Route::view('iqac', 'staticcontent.iqac')->name('iqac');

Route::view('dvv-clarifications-quantitative-metrics', 'staticcontent.dvv-clarifications-quantitative-metrics')->name('dvv-clarifications-quantitative-metrics');

Route::view('dvv-clarifications-extended-profile', 'staticcontent.dvv-clarifications-extended-profile')->name('dvv-clarifications-extended-profile');

Route::view('sss-survey', 'staticcontent.sss-survey')->name('sss-survey');

Route::view('criterion-1', 'staticcontent.criterion-1')->name('criterion-1');

Route::view('criterion-2', 'staticcontent.criterion-2')->name('criterion-2');

Route::view('criterion-3', 'staticcontent.criterion-3')->name('criterion-3');

Route::view('criterion-4', 'staticcontent.criterion-4')->name('criterion-4');

Route::view('criterion-5', 'staticcontent.criterion-5')->name('criterion-5');

Route::view('criterion-6', 'staticcontent.criterion-6')->name('criterion-6');

Route::view('criterion-7', 'staticcontent.criterion-7')->name('criterion-7');

Route::view('centers', 'staticcontent.centers')->name('centers');

Route::view('mandatory-disclosures1', 'staticcontent.mandatory-disclosures')->name('mandatory-disclosures1');

Route::view('npte1', 'staticcontent.nptel')->name('npte1');

Route::view('video-gallery', 'staticcontent.video-gallery')->name('video-gallery');

Route::view('picture-gallery', 'staticcontent.picture-gallery')->name('picture-gallery');

Route::view('facilities1', 'staticcontent.facilities')->name('facilities1');

Route::view('accreditations-affiliations', 'staticcontent.accreditations-affiliations')->name('accreditations-affiliations');

Route::view('place-8', 'staticcontent.place-8')->name('place-8');

Route::view('place-9', 'staticcontent.place-9')->name('place-9');

Route::view('place-10', 'staticcontent.place-10')->name('place-10');

Route::view('place-11', 'staticcontent.place-11')->name('place-11');

Route::view('place-12', 'staticcontent.place-12')->name('place-12');

Route::view('place-13', 'staticcontent.place-13')->name('place-13');

Route::view('place-14', 'staticcontent.place-14')->name('place-14');

Route::view('place-15', 'staticcontent.place-15')->name('place-15');

Route::view('place-16', 'staticcontent.place-16')->name('place-16');

Route::view('place-17', 'staticcontent.place-17')->name('place-17');

Route::view('place-18', 'staticcontent.place-18')->name('place-18');

Route::view('place-19', 'staticcontent.place-19')->name('place-19');

Route::view('place-20', 'staticcontent.place-20')->name('place-20');

Route::view('place-21', 'staticcontent.place-21')->name('place-21');

Route::view('place-22', 'staticcontent.place-22')->name('place-22');
Route::view('studentclub1', 'staticcontent.studentclub')->name('place-22');
Route::view('awards', 'staticcontent.awards')->name('awards');
Route::view('research-project', 'staticcontent.research-project')->name('research-project');
Route::view('innovation-center1', 'staticcontent.innovation-center')->name('innovation-center1');
Route::view('teaching-center1', 'staticcontent.teaching-center')->name('teaching-center1');
Route::view('ibm', 'staticcontent.ibm')->name('ibm');
Route::view('anti-plagiarism1', 'staticcontent.anti-plagiarism')->name('anti-plagiarism1');
// Route::view('mandatory-disclosures','staticcontent.mandatory-disclosures')->name('mandatory-disclosures');
Route::view('about-iqac', 'staticcontent.about-iqac')->name('about-iqac');
Route::view('place-contact', 'staticcontent.place-contact')->name('place-contact');
Route::view('radio-901', 'staticcontent.radio-90')->name('radio-901');
Route::view('mba1', 'staticcontent.mba')->name('mba1');
Route::view('the-board', 'staticcontent.the-board')->name('the-board');
Route::view('journal-archive1', 'staticcontent.journal-archive')->name('journal-archive1');
Route::view('editorial-policy1', 'staticcontent.editorial-policy')->name('editorial-policy1');
Route::view('mba-contact', 'staticcontent.mba-contact')->name('mba-contact');
Route::view('subscription1', 'staticcontent.subscription')->name('subscription1');
Route::view('call-for-papers1', 'staticcontent.call-for-papers')->name('call-for-papers1');
Route::view('2020research-project', 'staticcontent.2020research-project')->name('2020research-project');
Route::view('2019research-project', 'staticcontent.2019research-project')->name('2019research-project');
Route::view('2018research-project', 'staticcontent.2018research-project')->name('2018research-project');
Route::view('2017research-project', 'staticcontent.2017research-project')->name('2017research-project');
Route::view('2016research-project', 'staticcontent.2016research-project')->name('2016research-project');
Route::view('2015research-project', 'staticcontent.2015research-project')->name('2015research-project');
Route::view('2014research-project', 'staticcontent.2014research-project')->name('2014research-project');
Route::view('2013research-project', 'staticcontent.2013research-project')->name('2013research-project');
Route::view('eeeresearch-project', 'staticcontent.eeeresearch-project')->name('eeeresearch-project');
Route::view('meresearch-project', 'staticcontent.meresearch-project')->name('meresearch-project');
Route::view('eceresearch-project', 'staticcontent.eceresearch-project')->name('eceresearch-project');
Route::view('cseresearch-project', 'staticcontent.cseresearch-project')->name('cseresearch-project');
Route::view('eflresearch-project', 'staticcontent.eflresearch-project')->name('eflresearch-project');
Route::view('mathsresearch-project', 'staticcontent.mathsresearch-project')->name('mathsresearch-project');
Route::view('physicsresearch-project', 'staticcontent.physicsresearch-project')->name('physicsresearch-project');
Route::view('chemistryresearch-project', 'staticcontent.chemistryresearch-project')->name('chemistryresearch-project');
Route::view('managementstudiesresearch-project', 'staticcontent.managementstudiesresearch-project')->name('managementstudiesresearch-project');
Route::view('computerapplicationsresearch-project', 'staticcontent.computerapplicationsresearch-project')->name('computerapplicationsresearch-project');
Route::view('researchproject', 'staticcontent.researchproject')->name('researchproject');
Route::view('newiqac', 'staticcontent.newiqac')->name('newiqac');
Route::view('aqarcriteria', 'staticcontent.aqarcriteria')->name('aqarcriteria');
Route::view('newiqac1', 'staticcontent.newiqac1')->name('newiqac1');
Route::view('abc', 'staticcontent.abc')->name('abc');
Route::view('newnaac', 'staticcontent.newnaac')->name('newnaac');
Route::view('nirf', 'staticcontent.nirf')->name('nirf');
Route::view('dts', 'staticcontent.dts')->name('dts');
Route::view('e-content', 'staticcontent.e-content')->name('e-content');
Route::view('dprannexures', 'staticcontent.dprannexures')->name('dprannexures');
Route::view('aicte-essentials', 'staticcontent.aicte-essentials')->name('aicte-essentials');
Route::view('discovery-service', 'staticcontent.discovery-service')->name('discovery-service');
Route::view('ugcaffairs', 'staticcontent.ugcaffairs')->name('ugcaffairs');
Route::view('mitsugcaffairs', 'staticcontent.mitsugcaffairs')->name('mitsugcaffairs');
Route::view('studentclubs', 'staticcontent.studentclubs')->name('studentclubs');
Route::view('cse-ai-ml', 'staticcontent.cse-ai-ml')->name('cse-ai-ml');
Route::view('iic', 'staticcontent.iic')->name('iic');
Route::view('ashv2024', 'staticcontent.ashv2024')->name('ashv2024');
Route::view('ugc-exam', 'staticcontent.ugc-exam')->name('ugc-exam');
Route::view('cells', 'staticcontent.cells')->name('cells');
Route::view('ipfc', 'staticcontent.ipfc')->name('ipfc');
Route::view('alumni', 'staticcontent.alumni')->name('alumni');
Route::view('ugresults', 'staticcontent.ugresults')->name('ugresults');
Route::view('pgresults', 'staticcontent.pgresults')->name('pgresults');
Route::view('results', 'staticcontent.results')->name('results');
Route::view('recountingpgresults', 'staticcontent.recountingpgresults')->name('recountingpgresults');

// Route::view('career-contact','content.career-contact')->name('career-contact');


