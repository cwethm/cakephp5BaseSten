<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $wordList
 */
?> 
<div id="updateWordListsLexicalEntriesIndex">
<div class="wordLists view col-12 columns modalviewer">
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
        <tr>
            <th scope="row"><?= __('Trashed') ?></th>
            <td><?= h($wordList->trashed) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Created') ?></th>
            <td><?= h($wordList->created) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('Modified') ?></th>
            <td><?= h($wordList->modified) ?></td>
        </tr>
    </table>
    <div>
    <?php 
       // echo $this->Html->link(__('add words to list'), ['controller' => 'LexicalEntriesWordLists', 'action' => 'addEntriesTo', $wordList->id], ['class'=>'btn modalformpopper alert alert-info', 'data-toggle'=>'modal', 'data-target'=>'#lexicalentrieswordlistsformmodal', 'data-title'=>'add entries tolist', 'data-add-table'=>'#notablepersists', 'data-save-div'=>'.addentriestosavediv', 'data-row-id'=>$wordList->id]); 
    
        echo $this->Form->create(null, ['horizontal'=>true,'url'=>['controller'=>'LexicalEntriesWordLists','action'=>'addEntriesTo', $wordList->id],'id'=>'addwordlistswordform', 'class'=>'ajaxsubmitform', 'data-save-div'=>'.new-entry-saved','data-add-table'=>'#']);
 // echo $this->Form->textarea('wordlists-lexical-entries-ids', [ 'class'=>'textareaTagifyField']); 
?>
<input
  type="text"
  name='word_list_id_tagit'
  class='tokenInput'   
  placeholder='write some tags' 
  value='css, html, javascript, css'
  data-blacklist='.NET,PHP' >
  <button class="tags--removeAllBtn" type="button">Remove all these tags ⬆</button>  
<?php
        echo  $this->Form->control('lexical_entries_word_lists_ids', ['type'=>'hidden']);
        echo  $this->Form->control('word_list_id', ['type'=>'hidden','value'=>$wordList->id]);
        echo  $this->Form->submit(__('add words to list'));
        echo  $this->Form->end();
    ?>
    <div class='new-entry-saved'></div> 
    </div>
    <div class="related">
        <h4><?= __('Related Lexical Entries') ?></h4>
        <div id="pagination-container">
        <?php
            echo "<div id='list-multiple-delete-action-form' class='list-multi-action ui-state-default'>";
                echo $this->Form->create(NULL, ['id'=>'list-delete-all-multi-form','url' => ['controller'=>'lexical-entries-word-lists', 'action' => 'ajax-delete-all']]);
                echo $this->Form->control('ids', ['type'=>'hidden', 'class'=>'idsinputfield', 'id'=>'list-delete-all-ids']);
                echo $this->Form->button($this->Html->icon('trash').' remove selected words from list', ['type' => 'submit','id'=>'list-ajax-delete-all-action']);
                echo $this->Form->end();
                //echo $this->Form->postLink(__('Delete All'), ['controller' => 'LexicalEntries', 'action' => 'ajax-delete-all' ], ['id'=>'ajax-delete-all-action', 'class'=>'btn', 'target'=>'_blank', 'data-target'=>'delete-all', 'data-table-name'=>'language-dictionary/lexical-entries' ]);
            echo "</div>";
        ?>
        <?php if (!empty($wordList->lexical_entries)): ?>
        <?php
            echo $this->Element('wordlist_entry_list');
        ?>
        <?php endif; ?>
        </div>
    </div>
</div>

<script> 
// $(document).ready(function() {
    var inputElm = document.querySelector('input[name=word_list_id_tagit]'),
    whitelist = ["A# .NET", "A# (Axiom)", "A-0 System", "A+", "A++", "ABAP", "ABC", "ABC ALGOL", "ABSET", "ABSYS", "ACC", "Accent", "Ace DASL", "ACL2", "Avicsoft", "ACT-III", "Action!", "ActionScript", "Ada", "Adenine", "Agda", "Agilent VEE", "Agora", "AIMMS", "Alef", "ALF", "ALGOL 58", "ALGOL 60", "ALGOL 68", "ALGOL W", "Alice", "Alma-0", "AmbientTalk", "Amiga E", "AMOS", "AMPL", "Apex (Salesforce.com)", "APL", "AppleScript", "Arc", "ARexx", "Argus", "AspectJ", "Assembly language", "ATS", "Ateji PX", "AutoHotkey", "Autocoder", "AutoIt", "AutoLISP / Visual LISP", "Averest", "AWK", "Axum", "Active Server Pages", "ASP.NET", "B", "Babbage", "Bash", "BASIC", "bc", "BCPL", "BeanShell", "Batch (Windows/Dos)", "Bertrand", "BETA", "Bigwig", "Bistro", "BitC", "BLISS", "Blockly", "BlooP", "Blue", "Boo", "Boomerang", "Bourne shell (including bash and ksh)", "BREW", "BPEL", "B", "C--", "C++ – ISO/IEC 14882", "C# – ISO/IEC 23270", "C/AL", "Caché ObjectScript", "C Shell", "Caml", "Cayenne", "CDuce", "Cecil", "Cesil", "Céu", "Ceylon", "CFEngine", "CFML", "Cg", "Ch", "Chapel", "Charity", "Charm", "Chef", "CHILL", "CHIP-8", "chomski", "ChucK", "CICS", "Cilk", "Citrine (programming language)", "CL (IBM)", "Claire", "Clarion", "Clean", "Clipper", "CLIPS", "CLIST", "Clojure", "CLU", "CMS-2", "COBOL – ISO/IEC 1989", "CobolScript – COBOL Scripting language", "Cobra", "CODE", "CoffeeScript", "ColdFusion", "COMAL", "Combined Programming Language (CPL)", "COMIT", "Common Intermediate Language (CIL)", "Common Lisp (also known as CL)", "COMPASS", "Component Pascal", "Constraint Handling Rules (CHR)", "COMTRAN", "Converge", "Cool", "Coq", "Coral 66", "Corn", "CorVision", "COWSEL", "CPL", "CPL", "Cryptol", "csh", "Csound", "CSP", "CUDA", "Curl", "Curry", "Cybil", "Cyclone", "Cython", "Java", "Javascript", "M2001", "M4", "M#", "Machine code", "MAD (Michigan Algorithm Decoder)", "MAD/I", "Magik", "Magma", "make", "Maple", "MAPPER now part of BIS", "MARK-IV now VISION:BUILDER", "Mary", "MASM Microsoft Assembly x86", "MATH-MATIC", "Mathematica", "MATLAB", "Maxima (see also Macsyma)", "Max (Max Msp – Graphical Programming Environment)", "Maya (MEL)", "MDL", "Mercury", "Mesa", "Metafont", "Microcode", "MicroScript", "MIIS", "Milk (programming language)", "MIMIC", "Mirah", "Miranda", "MIVA Script", "ML", "Model 204", "Modelica", "Modula", "Modula-2", "Modula-3", "Mohol", "MOO", "Mortran", "Mouse", "MPD", "Mathcad", "MSIL – deprecated name for CIL", "MSL", "MUMPS", "Mystic Programming L"];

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
    console.log("original input value: ", inputElm.value)
    tagify.off('add', onAddTag) // exmaple of removing a custom Tagify event
}

// tag remvoed callback
function onRemoveTag(e){
    console.log("onRemoveTag:", e.detail, "tagify instance value:", tagify.value)
}

// on character(s) added/removed (user is typing/deleting)
function onInput(e){
    console.log("onChange: ", e.detail);
    tagify.whitelist = null; // reset current whitelist
    tagify.loading(true) // show the loader animation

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
            language: "1,2"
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
}

// invalid tag added callback
function onTagClick(e){
    console.log(e.detail);
    console.log("onTagClick: ", e.detail);
}

function onTagifyFocusBlur(e){
    console.log(e.type, "event fired")
}

function onDropdownSelect(e){
    console.log("onDropdownSelect: ", e.detail)
    console.log("onDropdownSelect data-d?: ", e.detail.data.id)

  var ids_field = document.getElementById("lexical-entries-word-lists-ids");
    var idlist = ids_field.value+','+e.detail.data.id;
    ids_field.value = idlist.replace(/^,/g, "");;
}

// });  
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
                $(savediv).html('<div style="color:red;">x'+xhr.msg+'</div>');
            },
            success: function( data )
            {
                $(savediv).html('<div style="color:green;">saved</div>');
                //$(addtable+' tbody').prepend(data);
            },
            complete: function()
            {
                $('.row-multi-selector').hide(13); 
                $("#loading").hide(200);  
                control.clearOptions();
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
</script>
</div>
    <?= $this->fetch('scriptBottom') ?>
