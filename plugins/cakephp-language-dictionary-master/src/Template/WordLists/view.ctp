<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $lexicalEntries
 */
        $this->Paginator->options([
            'model' => 'LexicalEntriesWordLists'
        ]);
      // Change a template
      $this->Paginator->setTemplates([
          'first' => '<li class="page-item first"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
          'prevActive' => '<li class="page-item prev"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
          'prevDisabled' => '',
          'nextDisabled' => '',
          'number' => '<li class="page-item"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
          'current' => '<li class="page-item active"><em><a class="page-link active" href="">{{text}}</a></em></li>',
          'nextActive' => '<li class="page-item next"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
          'last' => '<li class="page-item last"><em><a class="page-link" href="{{url}}">{{text}}</a></em></li>',
      ]);
    // removed pagination section to be in its own block
?>
<div class='row'>
    <div class="WordLists index col-6 col content">
    <h3><?= h($wordList->name) ?></h3>
        <table class="vertical-table"> 
            <tr>
                <th scope="row"><?= __('User') ?></th>
                <td><?= $wordList->has('user') ? $this->Html->link($wordList->user->id, ['plugin'=>'Usermgmt','controller' => 'Users', 'action' => 'view', $wordList->user->id]) : '' ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('List Type') ?></th>
                <td><?= h($wordList->list_type) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('Name') ?></th>
                <td><?= h($wordList->name) ?></td>
            </tr>
            <tr>
                <th scope="row" class="d-none"><?= __('Description') ?></th>
                <td><?= h($wordList->description) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('Id') ?></th>
                <td><?= $this->Number->format($wordList->id) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('total lexical entries') ?></th>
                <td><?= $this->Number->format($totalLexixcalEntries) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('Tag Count') ?></th>
                <td><?= $this->Number->format($wordList->tag_count) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('Created By') ?></th>
                <td><?= $this->Number->format($wordList->created_by) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= __('Modified By') ?></th>
                <td><?= $this->Number->format($wordList->modified_by) ?></td>
            </tr>
        </table>
    </div>
    <div class="col-6">
        <div>
            <?php 
               // echo $this->Html->link(__('add words to list'), ['controller' => 'LexicalEntriesWordLists', 'action' => 'addEntriesTo', $wordList->id], ['class'=>'btn modalformpopper alert alert-info', 'data-toggle'=>'modal', 'data-target'=>'#lexicalentrieswordlistsformmodal', 'data-title'=>'add entries tolist', 'data-add-table'=>'#notablepersists', 'data-save-div'=>'.addentriestosavediv', 'data-row-id'=>$wordList->id]); 
            
                echo $this->Form->create('LexicalEntriesWordLists', ['horizontal'=>true,'url'=>['controller'=>'LexicalEntriesWordLists','action'=>'addEntriesTo', $wordList->id],'id'=>'addwordlistswordform', 'class'=>'ajaxsubmitform', 'data-save-div'=>'.new-entry-saved','data-add-table'=>'#']);
         // echo $this->Form->textarea('wordlists-lexical-entries-ids', [ 'class'=>'textareaTagifyField']); 
        ?>
<?php
    echo $this->Form->radio('language_id', [ 1 => 'Secwepemctsin', 2 => 'English'], ['class'=>'list_entry_search_language_select']);
?>
        <input
          type="text"
          name='word_list_id_tagit'
          class='tokenInput'   
          placeholder='write some tags' 
          value=''
          data-blacklist='' >
          <button class="tags--removeAllBtn" type="button">Remove all these tags ⬆</button>  
        <?php
                echo  $this->Form->control('LexicalEntriesWordLists.lexical_entries_word_lists_ids', ['id'=>'lexical_entries_word_lists_ids', 'type'=>'hidden','value'=>'']);
                echo  $this->Form->control('LexicalEntriesWordLists.word_list_id', ['type'=>'hidden','value'=>$wordList->id]);
                echo  $this->Form->submit(__('add words to list'));
                echo  $this->Form->end();
            ?>
            <div class='new-entry-saved'></div> 
            </div>
    </div>
    <div class="row">
        <div class="col-12">
        </div>
    </div>
</div>
<div class='row'>
    <div class="index col-12 col">
    <?php
       echo "<div id='list-multiple-delete-action-form' class='list-multi-action ui-state-default'>";
        echo $this->Form->create(NULL, ['id'=>'list-delete-all-multi-form','url' => ['controller'=>'lexical-entries-word-lists', 'action' => 'ajax-delete-all']]);
        echo $this->Form->control('ids', ['type'=>'hidden', 'class'=>'idsinputfield', 'id'=>'list-delete-all-ids']);
        echo $this->Form->button($this->Html->icon('trash').' remove selected words from list', ['type' => 'submit','id'=>'list-ajax-delete-all-action']);
        echo $this->Form->end();
        //echo $this->Form->postLink(__('Delete All'), ['controller' => 'LexicalEntries', 'action' => 'ajax-delete-all' ], ['id'=>'ajax-delete-all-action', 'class'=>'btn', 'target'=>'_blank', 'data-target'=>'delete-all', 'data-table-name'=>'language-dictionary/lexical-entries' ]);
        echo "</div>";
      ?>

    </div>
</div>
<div class='row'>
    <div class="LexicalEntriesWordLists index col-9 col content">
        <div class="m-0 p-o" id="pagination-container">
            <?php 
               //echo $this->Element('min_entries_list'); 
               echo $this->Element('wordlist_entry_list', ['finderoptions'=>$finderoptions]); 
            ?>
        </div>
    </div>
    <div class='col-3'>
        <p> </p>
    </div>
</div>
<script>
  var inputElm = document.querySelector('input[name=word_list_id_tagit]'),
    whitelist = [];

// initialize Tagify on the above input node reference
var tagify = new Tagify(inputElm, {
    delimiters : null,
    templates : {
        tag : function(tagData){
            try{
                return `<tag title='${tagData.name}' contenteditable='false' spellcheck="false" class='tagify__tag ${tagData.class ? tagData.class : ""}' ${this.getAttributes(tagData)} >
                        <x title='remove tag' class='tagify__tag__removeBtn'></x>
                        <div>
                            <span class='tagify__tag-text'>${tagData.value}</span>
                        </div>
                    </tag>`
            }
            catch(err){}
        },

        dropdownItem : function(tagData){
            try{
                return `<div ${this.getAttributes(tagData)} class='tagify__dropdown__item ${tagData.class ? tagData.class : ""}' >
                            <span>${tagData.name}</span>
                        </div>`
            }
            catch(err){ console.error(err)}
        }
    },
    enforceWhitelist: true,
    whitelist: inputElm.value.trim().split(/\s*,\s*/) // Array of values. stackoverflow.com/a/43375571/104380
})


// "remove all tags" button event listener
document.querySelector('.tags--removeAllBtn')
    .addEventListener('click', tagify.removeAllTags.bind(tagify))

// Chainable event listeners
tagify.on('add', onAddTag)
      .on('remove', onRemoveTag)
      .on('input', onInput)
      .on('edit', onTagEdit)
      .on('invalid', onInvalidTag)
      .on('click', onTagClick)
      .on('focus', onTagifyFocusBlur)
      .on('blur', onTagifyFocusBlur)
      .on('dropdown:hide dropdown:show', e => console.log(e.type))
      .on('dropdown:select', onDropdownSelect)

var mockAjax = (function mockAjax(){
    var timeout;
    return function(duration){
        clearTimeout(timeout); // abort last request
        return new Promise(function(resolve, reject){
            timeout = setTimeout(resolve, duration || 700, whitelist)
        })
    }
})()

// tag added callback
function onAddTag(e){
    console.log("onAddTag: ", e.detail);
    console.log("onAddTag lexical_entry_id:", e.detail.data.id);
    console.log("original input value: ", inputElm.value)
    var ids_field = document.getElementById("lexical_entries_word_lists_ids");
    var idlist = ids_field.value+','+e.detail.data.id;
    ids_field.value = idlist.replace(/^,/g, "");
    tagify.off('add', onAddTag) // exmaple of removing a custom Tagify event
}

// tag remvoed callback
function onRemoveTag(e){
    console.log("onRemoveTag:", e.detail, "tagify instance value:", tagify.value)
}

// on character(s) added/removed (user is typing/deleting)
function onInput(e){
    console.log("onInput: ", e.detail);
    tagify.whitelist = null; // reset current whitelist
    tagify.loading(true) // show the loader animation
    var langid = $("input.list_entry_search_language_select[name='language_id']:checked").val();
    // get new whitelist from a delayed mocked request (Promise)
    // mockAjax()
    //     .then(function(result){
    //         tagify.settings.whitelist = result.concat(tagify.value) // add already-existing tags to the new whitelist array

    //         tagify
    //             .loading(false)
    //             // render the suggestions dropdown.
    //             .dropdown.show(e.detail.value);
    //     })
    //     .catch(err => tagify.dropdown.hide())
    $.ajax({
        
        url: '/language-dictionary/lexical-entries/add-auto-complete',
        method: 'get',
        dataType: 'json',
        data: {
            term: e.detail.value,
            language: langid
        },
        beforeSend: function(xhr) {
            //WLcontrol.clearOptions();
        },
        complete: function(response) {
        console.log(response.responseJSON);
            tagify.settings.whitelist = response.responseJSON; // add already-existing tags to the new whitelist array
            tagify
                .loading(false)
                // render the suggestions dropdown.
                .dropdown.show(e.detail.value);
        },
        error: function(e) {
            alert("An error occurred: " + e.responseText.message);
            console.log(e);
            tagify.dropdown.hide();
        },
    });
}

function onTagEdit(e){
    console.log("onTagEdit: ", e.detail);
}

// invalid tag added callback
function onInvalidTag(e){
    console.log("onInvalidTag: ", e.detail);
    console.log("onInvalidTag data-d?: ", e.detail.data.id);
}

// invalid tag added callback
function onTagClick(e){
    console.log(e.detail);
    console.log("onTagClick: ", e.detail);
}

function onTagifyFocusBlur(e){
    console.log(e.type, "event fired");
    console.log("e.data: ", e.detail );
    console.log("e.data: ", e.data );
}

function onDropdownSelect(e){
    console.log("onDropdownSelect: ", e.detail);
    console.log("onDropdownSelect data-d?: ", e.detail.data.id);
    var ids_field = document.getElementById("LexicalEntriesWordLists[lexical_entries_word_lists_ids]");
    var idlist = ids_field.value+','+e.detail.data.id;
    ids_field.value = idlist.replace(/^,/g, "");
}
    $(document).ready(function() {
        $('th.list-row-select-check-all').html("<input type='checkbox' name='list-row-select-check-all' class='list-row-select-check-all'>");
    $("#lexical-entry-word-lists-list-table").on('change', '.list-row-select-check-all', function (event) {
        $("input.list-row-select-checkbox").prop('checked', $(this).prop('checked') ); //('checked', $(this).prop('checked'));
        var idsList = "";
        var idsArr = [];
        var rowsSelected = 0;
        $('input.list-row-select-checkbox:checked').each(function(index){
            idsList += $(this).closest('tr').data('row-id')+",";
            rowsSelected = 1;
        })
        $('.listidsLog').html('');
        if(rowsSelected==1)
        {
            $('.list-multi-action').show(23);
        }
        else
        {
            $('.list-multi-action').hide(31);
        }
        $('.listidsLog').html(idsList);
        $('.idsinputfield').val(idsList);
        console.log(idsList);
    });
    $("#lexical-entry-word-lists-list-table").on('click', '.list-row-select-checkbox', function(event){
        var idsList = "";
        var idsArr = [];
        var rowsSelected = 0;
        $('input.list-row-select-checkbox:checked').each(function(index){
            idsList += $(this).closest('tr').data('row-id')+",";
            rowsSelected = 1;
        })
        $('.listidsLog').html('');
        if(rowsSelected==1)
        {
            $('.list-multi-action').show(23);
        }
        else
        {
            $('.list-multi-action').hide(31);
        }
        $('.listidsLog').html(idsList);
        $('.idsinputfield').val(idsList);
        console.log(idsList);
    });
    $(document).ready(function() {
    
    
    $('.ajaxsubmitform').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var addtable = form.data('add-table');
        var savediv = form.data('save-div');
        var formData = form.serialize();
        // send form with ajax
        $.ajax({
            type: "POST",
            url: form.attr('action'),
            datatype: 'html',
            data: formData,
            beforeSend: function(xhr) {
                xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                //$('#pagination-container').hide(53);
                $("#loading").show(42);  
            },
            error: function( xhr )
            {
               // $(savediv).html('<div style="color:red;">x'+xhr.msg+'</div>');
            },
            success: function( data )
            {
               // $(savediv).html('<div style="color:green;">saved</div>');
                //$(addtable+' tbody').prepend(data);
                    if (data) {
                        $('#lexical-entry-word-lists-list-table tbody').prepend(data);
                    }
            },
            complete: function()
            {
                $('.row-multi-selector').hide(13); 
                $("#loading").hide(200);  
                //control.clearOptions();
                form.trigger("reset");
            }
        });
    });
    
        $("#list-delete-all-multi-form").on('submit', function (event) {
            event.preventDefault();  
            var form = $(this);
            var thisHref = form.attr('action');
            if (!thisHref) {
                return false;
            }
            $.ajax({
                    type: 'post',
                    url: thisHref,
                    data: form.serialize(),
                    processData: false,  // tell jQuery not to process the data
                    contentType: false,   // tell jQuery not to set contentType
                    beforeSend: function(xhr) {
                        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                        //$('#pagination-container').hide(53);
                        $("#loading").show(200);  
                    },
                    success: function(response) {
                        if (response.error) {
                            alert(response.error);
                            console.log(response.error);
                        }
                        if (response) {
                            console.log(response);
                            var deletedids = response.split(",");
                            deletedids.forEach(removeListItemsById);
                            $(".row-select-checkbox").prop("checked", false);
                            //$('.idsLog').html('');
                            $("#loading").hide(200);  
                            //$('#pagination-container').show(23);
                        }
                    },
                    error: function(e) {
                        alert("An error occurred: " + e.responseText.message);
                        console.log(e);
                    }
                });
            $("#loading").hide(200);  
            //$("#pagination-container").show(23);

            return false; 
        });
    });
    });
</script>