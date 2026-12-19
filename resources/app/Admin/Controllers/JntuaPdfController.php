<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Jantumenu;
use App\Models\Jantupdf;

class JntuaPdfController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Pdf File ';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Jantupdf);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

       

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
        $show = new Show(Jantupdf::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('title', __('Title'));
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
          $form = new Form(new Jantupdf);
                 $menu_options = Jantumenu::where('status','=','1')->pluck('name', 'id');
              $form->select('menu','menu')->options($menu_options);
             $form->text('title',' title');
          
               $form->file('pdfFile','Pdf File')->move('jntua')->removable();
           $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

          
        
            
        return $form;
    }
}
