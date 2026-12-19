<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Ugdownloadpdf;
use App\Models\Ugdownloadmmenu;

class UgDownloadPdfController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Ug download Pdf';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Ugdownloadpdf);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('title', __('Title'));
        // $grid->column('created_at', __('Created at'));
        // $grid->column('updated_at', __('Updated at'));

       $grid->filter(function($filter){
    $filter->disableIdFilter();
  $filter->equal('menu')->select(Ugdownloadmmenu::pluck('menu_name','id')->toArray());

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
        $show = new Show(Ugdownloadpdf::findOrFail($id));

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
          $form = new Form(new Ugdownloadpdf);


             $menu_options = Ugdownloadmmenu::where('status','=','1')->pluck('menu_name', 'id');
              $form->select('menu','Download sub Menu')->options($menu_options);
               $form->text('title','Pdf title');
             $form->file('dwn_pdf','Pdf File')->move('ugc')->removable();;
            $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

           $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));
        
            
        return $form;
    }
}
