import Extend from 'flarum/common/extenders';
import app from 'flarum/admin/app';

export default [
  new Extend.Admin()
    .setting(() => ({
      setting: 'datlechin-scroll-buttons.scroll-to-top-button',
      type: 'boolean',
      label: app.translator.trans('datlechin-scroll-buttons.admin.settings.scroll_to_top_label'),
      help: app.translator.trans('datlechin-scroll-buttons.admin.settings.scroll_to_top_help'),
    }))
    .setting(() => ({
      setting: 'datlechin-scroll-buttons.scroll-to-bottom-button',
      type: 'boolean',
      label: app.translator.trans('datlechin-scroll-buttons.admin.settings.scroll_to_bottom_label'),
      help: app.translator.trans('datlechin-scroll-buttons.admin.settings.scroll_to_bottom_help'),
    })),
];
