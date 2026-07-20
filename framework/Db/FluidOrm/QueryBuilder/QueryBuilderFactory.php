<?php

namespace LaraCore\Framework\Db\FluidOrm\QueryBuilder;

use LaraCore\Framework\Db\FluidOrm\QueryBuilder\Exceptions\QueryBuilderException;

class QueryBuilderFactory
{
  public function __construct()
  {
  }

  public function create(string $queryBuilderString): QueryBuilderInterface
  {
    if (!$queryBuilderString instanceof QueryBuilderInterface) {
      throw new QueryBuilderException($queryBuilderString . ' is not a valid QueryBuilder');
    }
    return $queryBuilderString;
  }
}
