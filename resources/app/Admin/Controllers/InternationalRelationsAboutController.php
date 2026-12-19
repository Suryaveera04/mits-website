<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Internationalrelationabout;
use App\Models\Upcomingevent;
class InternationalRelationsAboutController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'International Relations';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Internationalrelationabout);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('heading', __('Title'));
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
        $show = new Show(Internationalrelationabout::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Title'));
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
        $form = new Form(new Internationalrelationabout);

       $form->tab('Content Section', function ($form) {

            $form->display('id', __('ID'));
            $form->text('banner_heading', __('Banner Title'));
            $form->image('banner_image', __('Banner Image'))->move('wec')->removable();
            $form->text('title','Title');
            $form->ckeditor('content', __('Content One'));
            $form->ckeditor('content_two', __('Content Two'));
            $form->divider(' Two card ');
               $form->text('card_heading_one', __(' Card one Heading'));
               $form->image('card_image_one', __('Card one Image'));
               $form->ckeditor('card_content_one', __('Content One'));
               $form->text('card_heading_two', __(' Card two Heading'));
               $form->image('card_image_two', __('Card two Image'));
               $form->ckeditor('card_content_two', __('Content two'));
               
             
            $galleryTab_options = Upcomingevent::all()->where('status','=','1')->pluck('title', 'id')->toArray();
            $form->multipleSelect('events','Events')->options($galleryTab_options);
            
            
            $form->display('created_at', __('Created At'));
            $form->display('updated_at', __('Updated At'));
                
        })->tab('Contact Details', function ($form) {

            $form->divider('Contact Details');

            $form->text('cnt_name', 'Name');
            $form->text('cnt_designation', 'Designation');
             $form->ckeditor('cnt_address', 'Address');
             $form->text('cnt_email', 'E Mail');
           $form->text('cnt_phone', 'Phone');
           

        })->tab('Senior Manager &
                    Students Counsellor', function ($form) {

            
    $form->divider('Senior Manager One');
    
            $form->text('name', 'Name');
             $form->text('designation', 'Designation');
             $form->ckeditor('address', 'Address');
             $form->text('email', 'E Mail');
           $form->text('phone', 'Phone');
           
           $form->divider('Senior Manager Two');
           
              $form->text('nametwo', 'Name');
             $form->text('designationtwo', 'Designation');
             $form->ckeditor('addresstwo', 'Address');
             $form->text('emailtwo', 'E Mail');
           $form->text('phonetwo', 'Phone');
           

        });;

        $form->saved(function(Form $form){
            admin_toastr('update success');
            return redirect('/admin/internationarelationabout/'.$form->model()->id.'/edit');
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
