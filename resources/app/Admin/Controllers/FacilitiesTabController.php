<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;

use App\Models\Facilitiestab;
use App\Models\Facilitietabpdf;

class FacilitiesTabController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Facilities tab';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Facilitiestab);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Title'));
        

       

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
        $show = new Show(Facilitiestab::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Title'));
       

       

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
          $form = new Form(new Facilitiestab);

             $form->text('name','Tab');
              $form->text('title','Title');
             $form->ckeditor('content','Content');
             
              $form->hasMany('facilitietabpdf', function (Form\NestedForm $form) {
               $form->text('pdf_title','Pdf Title');
              $form->file('pdf')->move('facilites')->removable();
              $form->text('link','Link');
              });
             
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;
    }
}
