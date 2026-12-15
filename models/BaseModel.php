<?php
class BaseModel {
 public function __construct(private PDO $db, private string $table, private string $pk, private array $fields) {}
 public function all():array { return $this->db->query("SELECT * FROM {$this->table} ORDER BY {$this->pk}")->fetchAll(); }
 public function find(int $id):array|false { $s=$this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->pk}=?"); $s->execute([$id]); return $s->fetch(); }
 public function create(array $data):array { $keys=array_keys($data); $columns=implode(',',$keys); $placeholders=implode(',',array_fill(0,count($keys),'?')); $s=$this->db->prepare("INSERT INTO {$this->table} ($columns) OUTPUT INSERTED.{$this->pk} VALUES ($placeholders)"); $s->execute(array_values($data)); $id=(int)$s->fetchColumn(); return $this->find($id); }
 public function update(int $id,array $data):array|false { $set=implode(',',array_map(fn($k)=>"$k=?",array_keys($data))); $s=$this->db->prepare("UPDATE {$this->table} SET $set WHERE {$this->pk}=?"); $s->execute([...array_values($data),$id]); return $this->find($id); }
 public function delete(int $id):void { $s=$this->db->prepare("DELETE FROM {$this->table} WHERE {$this->pk}=?"); $s->execute([$id]); }
}
