/**
 * Block editor side of the MagicReply Reviews block. The front end is
 * rendered by magicreply_render_block() in PHP, so save() returns null.
 */
(function (blocks, element, components, blockEditor, i18n) {
  var __ = i18n.__;
  var TEXT_DOMAIN = 'magicreply-reviews';
  var el = element.createElement;
  var TextControl = components.TextControl;
  var SelectControl = components.SelectControl;
  var PanelBody = components.PanelBody;
  var InspectorControls = blockEditor.InspectorControls;

  // The id alone, or the id read from a pasted MagicReply embed code
  // (data-magicreply-widget="..."), the same as magicreply_sanitize_widget_id().
  function widgetIdFrom(value) {
    var text = String(value || '');
    var match = /data-magicreply-widget\s*=\s*["']?\s*([A-Za-z0-9_-]+)/i.exec(text);
    return match ? match[1] : text.replace(/[^A-Za-z0-9_-]/g, '');
  }
  var useBlockProps = blockEditor.useBlockProps;

  var attributes = {
    widgetId: { type: 'string', default: '' },
    height: { type: 'string', default: 'auto' },
    theme: { type: 'string', default: '' },
  };

  // Version 1.1.0 and earlier saved the mount div in the post, with the
  // theme defaulting to light. Posts saved then still open without an error
  // and keep the light theme.
  var savedMountV1 = {
    attributes: {
      widgetId: { type: 'string', default: '' },
      height: { type: 'string', default: 'auto' },
      theme: { type: 'string', default: 'light' },
    },
    save: function (props) {
      var a = props.attributes;
      if (!a.widgetId) {
        return null;
      }
      return el('div', {
        id: 'magicreply-reviews',
        'data-magicreply-widget': a.widgetId,
        'data-height': a.height,
        'data-theme': a.theme,
      });
    },
  };

  blocks.registerBlockType('magicreply/reviews', {
    apiVersion: 3,
    title: __('MagicReply Reviews', TEXT_DOMAIN),
    icon: 'star-filled',
    category: 'widgets',
    attributes: attributes,
    supports: { html: false },
    deprecated: [savedMountV1],

    edit: function (props) {
      var a = props.attributes;
      var blockProps = useBlockProps ? useBlockProps() : { className: props.className };

      return el(
        'div',
        blockProps,
        el(
          InspectorControls,
          {},
          el(
            PanelBody,
            { title: __('Widget settings', TEXT_DOMAIN), initialOpen: true },
            el(TextControl, {
              label: __('Widget ID', TEXT_DOMAIN),
              help: __('Paste the embed code from MagicReply, or only its widget id. Leave blank to use the one saved under Settings > MagicReply Reviews.', TEXT_DOMAIN),
              value: a.widgetId,
              onChange: function (value) {
                props.setAttributes({ widgetId: widgetIdFrom(value) });
              },
            }),
            el(TextControl, {
              label: __('Height', TEXT_DOMAIN),
              help: __('"auto" or a number of pixels.', TEXT_DOMAIN),
              value: a.height,
              onChange: function (value) {
                props.setAttributes({ height: value });
              },
            }),
            el(SelectControl, {
              label: __('Theme', TEXT_DOMAIN),
              value: a.theme,
              options: [
                { label: __('As set in MagicReply', TEXT_DOMAIN), value: '' },
                { label: __('Light', TEXT_DOMAIN), value: 'light' },
                { label: __('Dark', TEXT_DOMAIN), value: 'dark' },
                { label: __('Auto (match the visitor)', TEXT_DOMAIN), value: 'auto' },
              ],
              onChange: function (value) {
                props.setAttributes({ theme: value });
              },
            }),
          ),
        ),
        el(
          'div',
          {
            style: {
              padding: '20px',
              backgroundColor: '#f6f0fd',
              borderRadius: '8px',
              textAlign: 'center',
              border: '2px dashed #c44be8',
            },
          },
          el('strong', {}, __('MagicReply Reviews', TEXT_DOMAIN)),
          el(
            'p',
            { style: { margin: '10px 0 0', color: '#555' } },
            a.widgetId
              ? __('Widget ID:', TEXT_DOMAIN) + ' ' + a.widgetId
              : __('Uses the widget id from Settings > MagicReply Reviews. The reviews show on the published page.', TEXT_DOMAIN),
          ),
        ),
      );
    },

    save: function () {
      return null;
    },
  });
})(
  window.wp.blocks,
  window.wp.element,
  window.wp.components,
  window.wp.blockEditor || window.wp.editor,
  window.wp.i18n,
);
