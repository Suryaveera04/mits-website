<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Ugprogrampdf;
use App\Models\Ugprogrammenu;

class UgProgramPdfController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Ug program Pdf';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Ugprogrampdf);

        $grid->column('id', __('ID'))->sortable();
         //$grid->column('order', __('Order'))->editable()->sortable();
        $grid->column('title', __('Title'));
        // $grid->column('created_at', __('Created at'));
        // $grid->column('updated_at', __('Updated at'));
        $grid->filter(function($filter){

    
    $filter->disableIdFilter();

  $filter->like('ug_pdf', 'Pdf');
  
  $filter->equal('menu')->select(Ugprogrammenu::pluck('menu_name','id')->toArray());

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
        $show = new Show(Ugprogrampdf::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
        // $show->field('created_at', __('Created at'));
        // $show->field('updated_at', __('Updated at'));

       

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
          $form = new Form(new Ugprogrampdf);


             $menu_options = Ugprogrammenu::where('status','=','1')->pluck('menu_name', 'id');
              $form->select('menu','Ug Menu')->options($menu_options);
               $form->text('title','Pdf title');
               
               
                
                // $form->multipleFile('ug_pdf', 'Pdf File')->removable()->uniqueName()->move('ugc');
                //   $form->text('heading','Heading');
                
           
               
             $form->file('ug_pdf','Pdf File')->move('ugc')->removable();
            $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
                
           $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
        
            
        return $form;
    }
}
