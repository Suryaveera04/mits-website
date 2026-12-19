<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Library;
use App\Models\Upcomingevent;

class LibraryController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Library Data';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Library);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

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
        $show = new Show(Library::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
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
        $form = new Form(new Library);

        $form->tab('Home', function ($form) {

            $form->display('id', __('ID'));
             $form->text('banner_heading', __('Banner heading'));
            $form->image('banner_image', __('Banner Image'))->move('librarys')->removable();
        
            
            $form->text('titleOne', __('Title First'));
            $form->ckeditor('contentOne', __('Content First'));
             $form->text('titleTwo', __('Title Two'));
            $form->ckeditor('contentTwo', __('Content Two'));
            
             $form->divider('Events');
            
          $event_options = Upcomingevent::where('status','=','1')->pluck('title', 'id');
            $form->multipleSelect('events','Event')->options($event_options); 
            
            
            $form->divider('First Contact Us');
            $form->text('cont_name', __('Name'));
           $form->text('cont_designation','Designation');
            $form->ckeditor('cont_address', __('Address'));
            $form->text('cont_phone', __('Phone'));
             $form->text('cont_email', __('Email'));
             
              $form->divider('Second Contact Us');
              
              $form->text('cont_nametwo', __('Name'));
           $form->text('cont_designationtwo','Designation');
            $form->ckeditor('cont_addresstwo', __('Address'));
            $form->text('cont_phonetwo', __('Phone'));
             $form->text('cont_emailtwo', __('Email'));
            
        })->tab('Library Resources', function ($form) {

           $form->text('lb_titleOne', __('Title First'));
            $form->ckeditor('lb_contentOne', __('Content First'));
             $form->text('lb_titleTwo', __('Title Two'));
            $form->ckeditor('lb_contentTwo', __('Content Two'));
           $form->text('lb_titleThree', __('Title Three'));
            $form->ckeditor('lb_contentThree', __('Content Three'));
             $form->text('lb_titleFour', __('Title Four'));
            $form->ckeditor('lb_contentFour', __('Content Four'));
            
             $form->text('lb_titleFive', __('Title Five'));
            $form->ckeditor('lb_contentFive', __('Content Five'));
             $form->text('lb_titleSix', __('Title Six'));
            $form->ckeditor('lb_contentSix', __('Content Six'));
        
           $form->text('lb_titleSeven', __('Title Seven'));
            $form->ckeditor('lb_contentSeven', __('Content Seven'));
             $form->text('lb_titleEight', __('Title Eight'));
            $form->ckeditor('lb_contentEight', __('Content Eight'));
        
          $form->text('lb_titleNine', __('Title Nine'));
            $form->ckeditor('lb_contentNine', __('Content Nine'));
             $form->text('lb_titleTen', __('Title Ten'));
            $form->ckeditor('lb_contentTen', __('Content Ten'));
        })->tab('E-Journals', function ($form) {

             $form->text('jr_title', __('Title'));
            $form->ckeditor('jr_content', __('Content'));
        
        })->tab('Achievements', function ($form) {
             $form->text('achiv_heading', __('Heading'));
            $form->ckeditor('achiv_content', __('Content'));
            // $form->image('right_bside_image', __('Right Side Image'))->move('librarys')->removable();
        
        
        
        });
        
       

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/library/'.$form->model()->id.'/edit');
        });

        $form->tools(function (Form\Tools $tools) {
            $tools->disableDelete();
            $tools->disableList();
        });

        $form->disableCreatingCheck(true);
        $form->disableEditingCheck(true);
        $form->disableViewCheck(true);
        $form->disableReset();

        return $form;
    }
}
