<?php


	namespace Core;

	use PDO;

	class Database {
		public PDO $connection;
		public $statement;

		public function __construct( $config, $username = 'root', $password = '1234' ) {
			$dsn = 'mysql:' . http_build_query( $config, '', ';' );
//			$dsn = 'mysql:host=localhost;dbname=myapp;port=3306';

			$this->connection = new PDO( $dsn, $username, $password, [
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			] );
		}

		public function query( $query, $params = [] ) {
			$this->statement = $this->connection->prepare( $query );

			$this->statement->execute( $params );

			return $this;
		}

		public function findOrAbort() {
			$result = $this->find();
			if ( ! $result ) {
				abort();
			}

			return $result;
		}

		public function find() {
			return $this->statement->fetch();
		}

		public function findAll() {
			return $this->statement->fetchAll();
		}
	}