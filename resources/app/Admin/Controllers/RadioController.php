<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Radio;



class RadioController extends AdminController

{

    /**

     * Title for current resource.

     *

     * @var string

     */

    protected $title = 'Radio';



    /**

     * Make a grid builder.

     *

     * @return Grid

     */

    protected function grid()

    {

        $grid = new Grid(new Radio);



        $grid->column('id', __('ID'))->sortable();
     
        $grid->column('hometitle', __('Title'));

       $grid->disableCreateButton();

        $grid->actions(function ($actions) {
            $actions->disableDelete();
        });

        return $grid;

    }




    /**

     * Make a show builder.

     *

     * @param mixed   $id

     * @return Show

     */

    protected function detail($id)

    {

        $show = new Show(Radio::findOrFail($id));



        $show->field('id', __('ID'));

        $show->field('hometitle', __('Title'));

        $show->field('created_at', __('Created at'));

        $show->field('updated_at', __('Updated at'));

      $show->panel()->tools(function ($tools) {
            $tools->disableList();
            $tools->disableDelete();
        });
       
        return $show;

    }



    /**

     * Make a form builder.

     *

     * @return Form

     */

    protected function form()

    {

        $form = new Form(new Radio);

          
           $form->text('banner_title', 'Banner Title');
            $form->image('banner_image','Banner Image')->move('radio')->removable();
            
            
              $form->tab('Home', function ($form) {

       
            $form->text('hometitle',  __('Title'));

            $form->ckeditor('homecontent', __('Content'));

            $form->text('homebutton', __('Button Title'));
             $form->text('homebuttonlink', __('Button Link'));
    
            $form->image('homeimage','Right side image')->move('radio')->removable();
              $form->divider('Vison & Misson');
            $form->text('vtitle', __('Vison title'));
             $form->text('vsubtitle', __('Vison Sub title'));
              $form->image('vimage', __('Vison Icon'))->move('radio')->removable();
            $form->ckeditor('vcontent','Vison Content');
    
            $form->text('mtitle', __('Misson title'));
             $form->text('msubtitle', __('Misson Sub title'));
              $form->image('mimage', __('Misson Icon'))->move('radio')->removable();
            $form->ckeditor('mcontent', __('Misson Content'));
           
          $form->divider('Image Gallery');
            $form->multipleImage('imagegallery', __('Image Gallery'))->move('radio')->removable();
            
             $form->divider('Mp3 Audio File');
            $form->file('mp3file', __('Mp3 Audio'))->move('radio')->removable();
            
           
            
        })->tab('About', function ($form) {

          $form->text('abouttitle',  __('Title'));

            $form->ckeditor('aboutcontent', __('Content'));
            
             $form->divider('Contact Us');

      

            $form->text('cntusheading',  __('Name'));

            $form->text('cntusdesign',  __('Designation'));

            $form->ckeditor('cntusAddress',  __('Address'));

            $form->text('cntusPhone',  __('Phone'));

            $form->text('cntusEmail',  __('Email'));
            
            
            
        })->tab('Programs', function ($form) {
             $form->ckeditor('programcontent', __('Content'));
            $form->hasMany('programimage', function (Form\NestedForm $form) {
              
              $form->image('image')->move('radio')->removable();
              $form->text('title',  __('Title'));
              });
        })->tab('Schedule', function ($form) {
             $form->text('scheduletitle',  __('Title'));
              $form->text('scheduleheading',  __('Heading'));
          $form->table('program_schedule', function ($table) {
          $table->text('time');
          $table->text('thought');
           
                  });
        })->tab('Archives', function ($form) {
           
            $form->text('archivtitle',  __('Title'));

            $form->ckeditor('archivcontent', __('Content'));
                 
        });
      

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();
        
        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/radio/'.$form->model()->id.'/edit');
         });
            
        return $form;

    }

}

