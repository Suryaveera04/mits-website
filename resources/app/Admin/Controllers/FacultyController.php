<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Subdepartment;

class FacultyController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Faculty';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Faculty);
       
        
        // $grid->column('id', __('ID'))->sortable();
        $grid->column('order', __('Order'))->editable()->sortable();
        $grid->column('heading', __('Faculty Name'));
        $grid->column('department', __('Department'))->sortable();
        
        $grid->filter(function($filter){

    
    $filter->disableIdFilter();

  
    $filter->like('order', 'Order');
  $filter->equal('department')->select(Department::pluck('mainTitle','mainTitle')->toArray());
   $filter->equal('subdepartment')->select(Subdepartment::pluck('title','title')->toArray());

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
        $show = new Show(Faculty::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Faculty Name'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Faculty);

        $form->display('id', __('ID'));
         $galleryTab_options = Department::all()->pluck('mainTitle', 'mainTitle')->toArray();
            $form->select('department','Department')->options($galleryTab_options);
             $galleryTab_options1 = Subdepartment::all()->pluck('title', 'title')->toArray();
            $form->select('subdepartment','Sub Department')->options($galleryTab_options1);
        $form->text('heading','Faculty Name');
        $form->image('image','Image')->move('faculty')->removable();
        $form->text('designation','Designation');
        $form->text('qualification','Qualification');
        $form->text('hIndex','H-Index (scopus)');
        
        $form->ckeditor('content','Description');
        $form->number('order','Order');
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
