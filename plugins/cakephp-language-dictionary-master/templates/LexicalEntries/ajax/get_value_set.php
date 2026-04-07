<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $lexicalEntry
 */
?> 
<?php
	$htmlout = "";
	foreach($lemonValueSets as $value)
	{
		$htmlout .= "<option value='".$value->name."'";
		if($value->name==$sel)
		{
			$htmlout .= " selected='selected'";
		}
		$htmlout .= ">".$value->label."</option>";
	}
	echo $htmlout;
?>
