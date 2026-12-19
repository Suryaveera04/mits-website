<?php

namespace App\Admin\Controllers;

use Encore\Admin\Controllers\AdminController;
use Encore\Admin\Form;
use Encore\Admin\Grid;
use Encore\Admin\Show;
use App\Models\Placementstattable;
use App\Models\Placementstat;
use App\Models\Placlist;

class PlacementstattableController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Placement Stats Table Content';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Placementstattable);

        $grid->column('id', __('ID'))->sortable();
        $grid->column('heading', __('Title'));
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
        $show = new Show(Placementstattable::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('heading', __('Title'));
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
        $form = new Form(new Placementstattable);

        $form->display('id', __('ID'));
        
        $form->text('heading','Company Name');

        $galleryTab_options = Placementstat::all()->where('status','=','1')->pluck('heading', 'id')->toArray();
        $form->select('placementStatFor','Placement Stat For')->options($galleryTab_options);
        
        
        //  $form->hasMany('placlist', function (Form\NestedForm $form) {
              
        //       $form->text('department');
        //       $form->text('count');
              
        //       });
              
    //   $form->table('plac', 'Placement', function ($table) {
                 
    //     $table->text('department');
    //     $table->number('count');

    //   });
            
        $form->number('eceCount', 'ECE Count')->default(0)->min(0);
        $form->number('cseCount', 'CSE Count')->default(0)->min(0);
        $form->number('eeeCount', 'EEE Count')->default(0)->min(0);
        $form->number('civil', 'Civil')->default(0)->min(0);
         $form->number('it', 'IT')->default(0)->min(0);
          $form->number('diploma', 'Diploma')->default(0)->min(0);
        $form->number('csit', 'CsIt')->default(0)->min(0);
        $form->number('mbaCount', 'MBA')->default(0)->min(0);
        $form->number('mechCount', 'MECH Count')->default(0)->min(0);
        $form->number('btCount', 'BT Count')->default(0)->min(0);
        $form->number('mcaCount', 'MCA Count')->default(0)->min(0);
        $form->number('mtech', 'M.Tech')->default(0)->min(0);
      
           
        $form->select('status','Status')->options([1 => 'Published', 0 => 'Not Published']);

        $form->display('created_at', __('Created At'));
        $form->display('updated_at', __('Updated At'));

        return $form;
    }
}
