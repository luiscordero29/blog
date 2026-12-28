<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\BeforeValidException;
use Firebase\JWT\ExpiredException;

function jwt_encode($payload)
{
    $key = env('JWT_SECRET');

    return JWT::encode($payload, $key, 'HS256');
}

function jwt_decode($jwt)
{
    $key = env('JWT_SECRET');

    return JWT::decode($jwt, new Key($key, 'HS256'));
}

function jwt_validate($jwt)
{
    $key = env('JWT_SECRET');

    try {
        JWT::decode($jwt, new Key($key, 'HS256'));
        return true;

    } catch (InvalidArgumentException $e) {
        return false;

    } catch (DomainException $e) {
        return false;

    } catch (SignatureInvalidException $e) {
        return false;

    } catch (BeforeValidException $e) {
        return false;

    } catch (ExpiredException $e) {
        return false;

    } catch (UnexpectedValueException $e) {
        return false;
    }
}