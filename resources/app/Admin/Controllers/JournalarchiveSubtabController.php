<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Journalarchivetab;
use App\Models\Journalarchivesubtab;

class JournalarchiveSubtabController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Journal Archive Heading';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Journalarchivesubtab);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('subtab_name', __('Title'));
         $grid->column('tab', __('Tab'))->select(Journalarchivetab::pluck('tab_name','id')->toArray());
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

        $grid->filter(function($filter)
           {
              $filter->disableIdFilter();
             $filter->equal('tab', __('Tab'))->select(Journalarchivetab::pluck('tab_name','id')->toArray());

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
        $show = new Show(Journalarchivesubtab::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('subtab_name', __('Title'));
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
          $form = new Form(new Journalarchivesubtab);

             $tab_options = Journalarchivetab::all()->where('status','=','1')->pluck('tab_name', 'id')->toArray();
               $form->select('tab','Tab')->options($tab_options);

             $form->text('subtab_name','Heading');
             $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);
            
              $form->hasMany('journalarchivepdf', function (Form\NestedForm $form) {
              $form->text('title',' title');
             $form->file('pdfFile','Pdf File')->move('jntua')->removable();
             $form->textarea('desp',' Description');
              
              });
            
          

          
        
            
        return $form;
    }
}
